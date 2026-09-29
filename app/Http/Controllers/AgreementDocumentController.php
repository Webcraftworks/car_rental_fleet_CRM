<?php

namespace App\Http\Controllers;

use App\Models\Agreement;
use App\Models\AgreementDocument;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class AgreementDocumentController extends Controller
{
    public function show(Request $request, Agreement $agreement, AgreementDocument $document): BinaryFileResponse
    {
        abort_unless($request->user()->can('permission', 'agreements.view'), 403);
        abort_unless($document->agreement_id === $agreement->id, 404);

        return $this->serve($document->document_path, $document->mime_type);
    }

    public function showLegacy(Request $request, Agreement $agreement): BinaryFileResponse
    {
        abort_unless($request->user()->can('permission', 'agreements.view'), 403);
        abort_if(blank($agreement->document_path), 404);

        return $this->serve($agreement->document_path);
    }

    public function showStoragePath(Request $request, Agreement $agreement, string $filename): BinaryFileResponse
    {
        abort_unless($request->user()->can('permission', 'agreements.view'), 403);

        $path = 'agreements/'.$agreement->id.'/'.$filename;
        $document = $agreement->documents()->where('document_path', $path)->first();

        if ($document) {
            return $this->serve($document->document_path, $document->mime_type);
        }

        abort_unless($agreement->document_path === $path, 404);

        return $this->serve($path);
    }

    private function serve(string $path, ?string $mimeType = null): BinaryFileResponse
    {
        $disk = collect(['public', 'local'])
            ->first(fn (string $name) => Storage::disk($name)->exists($path));

        abort_if($disk === null, 404);

        $mimeType = $mimeType ?: Storage::disk($disk)->mimeType($path) ?: 'application/octet-stream';

        return response()->file(Storage::disk($disk)->path($path), [
            'Content-Type' => $mimeType,
            'Content-Disposition' => 'inline; filename="'.basename($path).'"',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }
}