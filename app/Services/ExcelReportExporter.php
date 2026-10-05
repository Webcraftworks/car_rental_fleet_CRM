<?php

namespace App\Services;

use RuntimeException;
use Illuminate\Support\Facades\Storage;
use ZipArchive;

class ExcelReportExporter
{
    public function create(array $report): string
    {
        if (! class_exists(ZipArchive::class)) {
            throw new RuntimeException('Excel export requires the PHP ZIP extension to be enabled.');
        }

        $path = tempnam(sys_get_temp_dir(), 'crm-report-');
        if ($path === false) {
            throw new RuntimeException('Unable to create a temporary Excel report file.');
        }

        $zip = new ZipArchive();
        if ($zip->open($path, ZipArchive::OVERWRITE) !== true) {
            @unlink($path);
            throw new RuntimeException('Unable to build the Excel report archive.');
        }

        try {
            $this->addWorkbookFiles($zip, $report);
            if (! $zip->close()) {
                throw new RuntimeException('Unable to finish the Excel report archive.');
            }
        } catch (\Throwable $exception) {
            $zip->close();
            @unlink($path);
            throw $exception;
        }

        return $path;
    }

    private function addWorkbookFiles(ZipArchive $zip, array $report): void
    {
        $columns = $report['columns'];
        $imagePaths = $report['image_paths'] ?? [];
        $images = [];
        $imageFiles = [];
        $drawingRelationships = [];
        $worksheetRows = [];
        $worksheetRows[] = $this->rowXml(1, [
            $this->cellXml('A1', $report['title'], 1),
        ]);
        $worksheetRows[] = $this->rowXml(2, [
            $this->cellXml('A2', 'Generated '.now()->format('d M Y, h:i A').' | '.count($report['rows']).' records', 2),
        ]);

        $headerCells = [];
        foreach ($columns as $index => $column) {
            $headerCells[] = $this->cellXml($this->columnName($index + 1).'3', $column, 3);
        }
        $worksheetRows[] = $this->rowXml(3, $headerCells, 30);

        foreach ($report['rows'] as $rowIndex => $row) {
            $excelRow = $rowIndex + 4;
            $cells = [];
            foreach ($columns as $columnIndex => $column) {
                $cellReference = $this->columnName($columnIndex + 1).$excelRow;
                $value = $row[$columnIndex] ?? '';
                if ($column === 'Image') {
                    $cells[] = $this->cellXml($cellReference, '', 6);
                    $imagePath = $imagePaths[$rowIndex] ?? null;
                    $drawing = $this->addImage($zip, $imagePath, $rowIndex, $excelRow);
                    if ($drawing !== null) {
                        $images[] = $drawing['xml'];
                        $imageFiles[] = $drawing;
                        $drawingRelationships[] = '<Relationship Id="rId'.$drawing['relationship_id'].'" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/image" Target="../media/'.$drawing['filename'].'"/>';
                    } elseif ($value) {
                        $cells[count($cells) - 1] = $this->cellXml($cellReference, (string) $value, 6);
                    }
                } else {
                    $cells[] = $this->cellXml($cellReference, (string) ($value ?? ''), 4 + ($rowIndex % 2));
                }
            }
            $worksheetRows[] = $this->rowXml($excelRow, $cells, isset($report['image_paths']) ? 48 : 24);
        }

        $lastColumn = $this->columnName(count($columns));
        $lastRow = max(3, count($report['rows']) + 3);
        $colDefinitions = [];
        foreach ($columns as $index => $column) {
            $width = $this->excelColumnWidth($column);
            $number = $index + 1;
            $colDefinitions[] = '<col min="'.$number.'" max="'.$number.'" width="'.$width.'" customWidth="1"/>';
        }

        $worksheet = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            .'<worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">'
            .'<sheetViews><sheetView showGridLines="0" workbookViewId="0"><pane ySplit="3" topLeftCell="A4" activePane="bottomLeft" state="frozen"/></sheetView></sheetViews>'
            .'<sheetFormatPr defaultRowHeight="18"/><cols>'.implode('', $colDefinitions).'</cols><sheetData>'.implode('', $worksheetRows).'</sheetData>'
            .'<autoFilter ref="A3:'.$lastColumn.$lastRow.'"/>'
            .(count($images) ? '<drawing r:id="rId1"/>' : '')
            .'</worksheet>';

        $zip->addFromString('[Content_Types].xml', $this->contentTypesXml(count($images) > 0, $imageFiles));
        $zip->addFromString('_rels/.rels', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            .'<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            .'<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/>'
            .'</Relationships>');
        $zip->addFromString('xl/workbook.xml', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            .'<workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">'
            .'<sheets><sheet name="'.$this->xml(substr($report['title'], 0, 31)).'" sheetId="1" r:id="rId1"/></sheets></workbook>');
        $zip->addFromString('xl/_rels/workbook.xml.rels', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            .'<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            .'<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet1.xml"/>'
            .'<Relationship Id="rId2" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/styles" Target="styles.xml"/>'
            .'</Relationships>');
        $zip->addFromString('xl/worksheets/sheet1.xml', $worksheet);
        $zip->addFromString('xl/styles.xml', $this->stylesXml());

        if (count($images)) {
            $zip->addFromString('xl/worksheets/_rels/sheet1.xml.rels', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
                .'<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
                .'<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/drawing" Target="../drawings/drawing1.xml"/>'
                .'</Relationships>');
            $zip->addFromString('xl/drawings/drawing1.xml', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
                .'<xdr:wsDr xmlns:xdr="http://schemas.openxmlformats.org/drawingml/2006/spreadsheetDrawing" xmlns:a="http://schemas.openxmlformats.org/drawingml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">'
                .implode('', $images).'</xdr:wsDr>');
            $zip->addFromString('xl/drawings/_rels/drawing1.xml.rels', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
                .'<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'.implode('', $drawingRelationships).'</Relationships>');
        }
    }

    private function addImage(ZipArchive $zip, ?string $relativePath, int $rowIndex, int $excelRow): ?array
    {
        if (! $relativePath) {
            return null;
        }

        $extension = strtolower(pathinfo($relativePath, PATHINFO_EXTENSION));
        $contentType = match ($extension) {
            'jpg', 'jpeg' => 'image/jpeg',
            'png' => 'image/png',
            'gif' => 'image/gif',
            'bmp' => 'image/bmp',
            default => null,
        };

        if ($contentType === null) {
            return null;
        }

        $source = Storage::disk('public')->path($relativePath);
        if (! is_file($source)) {
            return null;
        }

        $imageNumber = $rowIndex + 1;
        $filename = 'image'.$imageNumber.'.'.$extension;
        if (! $zip->addFile($source, 'xl/media/'.$filename)) {
            throw new RuntimeException('Unable to add a customer or owner image to the Excel report.');
        }

        $row = $excelRow - 1;
        $drawing = '<xdr:twoCellAnchor editAs="oneCell"><xdr:from><xdr:col>0</xdr:col><xdr:colOff>40000</xdr:colOff><xdr:row>'.$row.'</xdr:row><xdr:rowOff>30000</xdr:rowOff></xdr:from>'
            .'<xdr:to><xdr:col>1</xdr:col><xdr:colOff>0</xdr:colOff><xdr:row>'.$row.'</xdr:row><xdr:rowOff>600000</xdr:rowOff></xdr:to>'
            .'<xdr:pic><xdr:nvPicPr><xdr:cNvPr id="'.$imageNumber.'" name="Photo '.$imageNumber.'"/><xdr:cNvPicPr><a:picLocks noChangeAspect="1"/></xdr:cNvPicPr></xdr:nvPicPr>'
            .'<xdr:blipFill><a:blip r:embed="rId'.$imageNumber.'"/><a:stretch><a:fillRect/></a:stretch></xdr:blipFill>'
            .'<xdr:spPr><a:prstGeom prst="rect"><a:avLst/></a:prstGeom></xdr:spPr></xdr:pic><xdr:clientData/></xdr:twoCellAnchor>';
        return [
            'xml' => $drawing,
            'filename' => $filename,
            'relationship_id' => $imageNumber,
            'content_type' => $contentType,
        ];
    }

    private function contentTypesXml(bool $hasImages, array $images): string
    {
        $types = [];
        foreach ($images as $image) {
            $extension = strtolower(pathinfo($image['filename'], PATHINFO_EXTENSION));
            $types[$extension] = $image['content_type'];
        }
        $defaults = '<Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>'
            .'<Default Extension="xml" ContentType="application/xml"/>'
            .implode('', array_map(fn ($extension, $type) => '<Default Extension="'.$extension.'" ContentType="'.$type.'"/>', array_keys($types), array_values($types)));

        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            .'<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">'.$defaults
            .'<Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/>'
            .'<Override PartName="/xl/worksheets/sheet1.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/>'
            .'<Override PartName="/xl/styles.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.styles+xml"/>'
            .($hasImages ? '<Override PartName="/xl/drawings/drawing1.xml" ContentType="application/vnd.openxmlformats-officedocument.drawing+xml"/>' : '')
            .'</Types>';
    }

    private function stylesXml(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            .'<styleSheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
            .'<fonts count="3"><font><sz val="11"/><name val="Calibri"/></font><font><b/><sz val="16"/><color rgb="FF263B50"/><name val="Calibri"/></font><font><b/><color rgb="FFFFFFFF"/><name val="Calibri"/></font></fonts>'
            .'<fills count="4"><fill><patternFill patternType="none"/></fill><fill><patternFill patternType="gray125"/></fill><fill><patternFill patternType="solid"><fgColor rgb="FFF2F6FA"/><bgColor indexed="64"/></patternFill></fill><fill><patternFill patternType="solid"><fgColor rgb="FF263B50"/><bgColor indexed="64"/></patternFill></fill></fills>'
            .'<borders count="2"><border><left/><right/><top/><bottom/><diagonal/></border><border><left style="thin"><color rgb="FFD3DCE4"/></left><right style="thin"><color rgb="FFD3DCE4"/></right><top style="thin"><color rgb="FFD3DCE4"/></top><bottom style="thin"><color rgb="FFD3DCE4"/></bottom><diagonal/></border></borders>'
            .'<cellStyleXfs count="1"><xf numFmtId="0" fontId="0" fillId="0" borderId="0"/></cellStyleXfs>'
            .'<cellXfs count="7"><xf numFmtId="0" fontId="0" fillId="0" borderId="0" xfId="0"/><xf numFmtId="0" fontId="1" fillId="0" borderId="0" xfId="0"/><xf numFmtId="0" fontId="0" fillId="0" borderId="0" xfId="0" applyAlignment="1"><alignment vertical="center"/></xf><xf numFmtId="0" fontId="2" fillId="3" borderId="1" xfId="0" applyAlignment="1"><alignment vertical="center"/></xf><xf numFmtId="0" fontId="0" fillId="0" borderId="1" xfId="0" applyAlignment="1"><alignment vertical="center"/></xf><xf numFmtId="0" fontId="0" fillId="2" borderId="1" xfId="0" applyAlignment="1"><alignment vertical="center"/></xf><xf numFmtId="0" fontId="0" fillId="0" borderId="1" xfId="0" applyAlignment="1"><alignment horizontal="center" vertical="center"/></xf></cellXfs>'
            .'<cellStyles count="1"><cellStyle name="Normal" xfId="0" builtinId="0"/></cellStyles></styleSheet>';
    }

    private function cellXml(string $reference, string $value, int $style): string
    {
        return '<c r="'.$reference.'" s="'.$style.'" t="inlineStr"><is><t xml:space="preserve">'.$this->xml($value).'</t></is></c>';
    }

    private function rowXml(int $number, array $cells, ?int $height = null): string
    {
        return '<row r="'.$number.'"'.($height ? ' ht="'.$height.'" customHeight="1"' : '').'>'.implode('', $cells).'</row>';
    }

    private function columnName(int $number): string
    {
        $name = '';
        while ($number > 0) {
            $remainder = ($number - 1) % 26;
            $name = chr(65 + $remainder).$name;
            $number = intdiv($number - 1, 26);
        }
        return $name;
    }

    private function excelColumnWidth(string $column): int
    {
        if ($column === 'Image') return 16;
        if (str_contains(strtolower($column), 'email') || str_contains(strtolower($column), 'address') || str_contains(strtolower($column), 'reason') || strtolower($column) === 'notes') return 32;
        if (in_array(strtolower($column), ['name', 'customer', 'owner', 'vehicle', 'country', 'registration', 'reference', 'emergency contact'], true)) return 24;
        return min(24, max(13, strlen($column) + 3));
    }

    private function xml(string $value): string
    {
        return htmlspecialchars($value, ENT_QUOTES | ENT_XML1, 'UTF-8');
    }
}
