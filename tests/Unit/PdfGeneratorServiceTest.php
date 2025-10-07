<?php

namespace Tests\Unit;

use App\Models\Application;
use App\Models\User;
use App\Services\PdfGeneratorService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PdfGeneratorServiceTest extends TestCase
{
    use RefreshDatabase;

    protected PdfGeneratorService $service;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
        $this->service = new PdfGeneratorService();
    }

    /** @test */
    public function it_can_generate_pdf_from_application()
    {
        $user = User::factory()->create(['name' => 'John Doe']);
        $application = Application::factory()->create([
            'user_id' => $user->id,
            'contact_email' => 'test@example.com',
        ]);

        $pdfPath = $this->service->generateApplicationPdf($application);

        $this->assertIsString($pdfPath);
        $this->assertStringContainsString('application_', $pdfPath);
        $this->assertStringEndsWith('.pdf', $pdfPath);
    }

    /** @test */
    public function generated_pdf_file_exists()
    {
        $user = User::factory()->create();
        $application = Application::factory()->create(['user_id' => $user->id]);

        $pdfPath = $this->service->generateApplicationPdf($application);

        $this->assertTrue(Storage::disk('public')->exists($pdfPath));
    }

    /** @test */
    public function pdf_filename_contains_application_id()
    {
        $user = User::factory()->create();
        $application = Application::factory()->create(['user_id' => $user->id]);

        $pdfPath = $this->service->generateApplicationPdf($application);

        $this->assertStringContainsString('application_' . $application->id, $pdfPath);
    }

    /** @test */
    public function it_can_delete_temp_pdf()
    {
        $tempFile = storage_path('app/temp/test.pdf');

        // Create temp directory if not exists
        if (!file_exists(storage_path('app/temp'))) {
            mkdir(storage_path('app/temp'), 0755, true);
        }

        // Create temp file
        file_put_contents($tempFile, 'test content');

        $this->assertFileExists($tempFile);

        $this->service->deleteTempPdf($tempFile);

        $this->assertFileDoesNotExist($tempFile);
    }

    /** @test */
    public function delete_temp_pdf_handles_non_existent_file_gracefully()
    {
        $nonExistentFile = storage_path('app/temp/nonexistent.pdf');

        // Should not throw exception
        $this->service->deleteTempPdf($nonExistentFile);

        $this->assertTrue(true); // If we reach here, no exception was thrown
    }

    /** @test */
    public function generated_pdf_is_stored_in_applications_directory()
    {
        $user = User::factory()->create();
        $application = Application::factory()->create(['user_id' => $user->id]);

        $pdfPath = $this->service->generateApplicationPdf($application);

        $this->assertStringStartsWith('applications/', $pdfPath);
    }
}
