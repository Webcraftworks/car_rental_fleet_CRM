<?php

namespace Tests\Feature;

use App\Rules\UploadSizeLimit;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Validator;
use Tests\TestCase;

class UploadSizeLimitTest extends TestCase
{
    public function test_images_are_limited_to_one_megabyte_and_other_files_to_five(): void
    {
        $smallImage = UploadedFile::fake()->image('small.jpg')->size(1024);
        $largeImage = UploadedFile::fake()->image('large.jpg')->size(1025);
        $smallDocument = UploadedFile::fake()->create('small.pdf', 5120, 'application/pdf');
        $largeDocument = UploadedFile::fake()->create('large.pdf', 5121, 'application/pdf');

        $this->assertTrue($this->validateUpload($smallImage)->passes());
        $this->assertSame('Images must not exceed 1 MB.', $this->validateUpload($largeImage)->errors()->first('upload'));
        $this->assertTrue($this->validateUpload($smallDocument)->passes());
        $this->assertSame('Files must not exceed 5 MB.', $this->validateUpload($largeDocument)->errors()->first('upload'));
        $this->assertTrue(Validator::make([], ['upload' => ['nullable', 'file', new UploadSizeLimit]])->passes());
    }

    private function validateUpload(UploadedFile $file): \Illuminate\Contracts\Validation\Validator
    {
        return Validator::make(['upload' => $file], [
            'upload' => ['required', 'file', new UploadSizeLimit],
        ]);
    }
}
