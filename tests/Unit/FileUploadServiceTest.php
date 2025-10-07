<?php

namespace Tests\Unit;

use App\Services\FileUploadService;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class FileUploadServiceTest extends TestCase
{
    protected FileUploadService $service;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
        $this->service = new FileUploadService();
    }

    /** @test */
    public function it_can_upload_single_file()
    {
        $file = UploadedFile::fake()->image('test.jpg');

        $result = $this->service->uploadFiles([$file]);

        $this->assertIsArray($result);
        $this->assertCount(1, $result);
        $this->assertArrayHasKey('original_name', $result[0]);
        $this->assertArrayHasKey('path', $result[0]);
        $this->assertArrayHasKey('size', $result[0]);
        $this->assertArrayHasKey('mime_type', $result[0]);
    }

    /** @test */
    public function it_can_upload_multiple_files()
    {
        $files = [
            UploadedFile::fake()->image('test1.jpg'),
            UploadedFile::fake()->image('test2.png'),
            UploadedFile::fake()->create('test.pdf', 100, 'application/pdf'),
        ];

        $result = $this->service->uploadFiles($files);

        $this->assertIsArray($result);
        $this->assertCount(3, $result);
    }

    /** @test */
    public function uploaded_files_are_stored_in_correct_directory()
    {
        $file = UploadedFile::fake()->image('test.jpg');

        $result = $this->service->uploadFiles([$file]);

        $this->assertStringStartsWith('applications/', $result[0]['path']);
        Storage::disk('public')->assertExists($result[0]['path']);
    }

    /** @test */
    public function it_stores_correct_file_information()
    {
        $file = UploadedFile::fake()->image('myfile.jpg', 100, 100);

        $result = $this->service->uploadFiles([$file]);

        $this->assertEquals('myfile.jpg', $result[0]['original_name']);
        $this->assertEquals('image/jpeg', $result[0]['mime_type']);
        $this->assertGreaterThan(0, $result[0]['size']);
    }

    /** @test */
    public function it_can_delete_uploaded_files()
    {
        $file = UploadedFile::fake()->image('test.jpg');
        $uploaded = $this->service->uploadFiles([$file]);

        // Verify file exists
        Storage::disk('public')->assertExists($uploaded[0]['path']);

        // Delete file
        $this->service->deleteFiles($uploaded);

        // Verify file is deleted
        Storage::disk('public')->assertMissing($uploaded[0]['path']);
    }

    /** @test */
    public function it_can_delete_multiple_files()
    {
        $files = [
            UploadedFile::fake()->image('test1.jpg'),
            UploadedFile::fake()->image('test2.png'),
        ];

        $uploaded = $this->service->uploadFiles($files);

        $this->service->deleteFiles($uploaded);

        foreach ($uploaded as $file) {
            Storage::disk('public')->assertMissing($file['path']);
        }
    }

    /** @test */
    public function delete_files_handles_non_existent_files_gracefully()
    {
        $files = [
            ['path' => 'non-existent-file.jpg']
        ];

        // Should not throw exception
        $this->service->deleteFiles($files);

        $this->assertTrue(true); // If we reach here, no exception was thrown
    }

    /** @test */
    public function it_can_get_full_file_path()
    {
        $file = UploadedFile::fake()->image('test.jpg');
        $uploaded = $this->service->uploadFiles([$file]);

        $fullPath = $this->service->getFilePath($uploaded[0]['path']);

        $this->assertIsString($fullPath);
        $this->assertStringContainsString($uploaded[0]['path'], $fullPath);
    }

    /** @test */
    public function it_handles_empty_files_array()
    {
        $result = $this->service->uploadFiles([]);

        $this->assertIsArray($result);
        $this->assertEmpty($result);
    }

    /** @test */
    public function it_handles_different_file_types()
    {
        $files = [
            UploadedFile::fake()->image('image.jpg'),
            UploadedFile::fake()->image('photo.png'),
            UploadedFile::fake()->create('document.pdf', 100, 'application/pdf'),
        ];

        $result = $this->service->uploadFiles($files);

        $this->assertEquals('image/jpeg', $result[0]['mime_type']);
        $this->assertEquals('image/png', $result[1]['mime_type']);
        $this->assertEquals('application/pdf', $result[2]['mime_type']);
    }
}
