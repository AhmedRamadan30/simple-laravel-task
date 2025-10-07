<?php

namespace App\Services;

use App\Models\Application;
use Omaralalwi\Gpdf\Facade\Gpdf;
use Illuminate\Support\Facades\Storage;

class PdfGeneratorService
{
    /**
     * Generate PDF from application data
     *
     * @param Application $application
     * @return string Path to generated PDF
     */
    public function generateApplicationPdf(Application $application): string
    {
        $html = view('pdf.application', ['application' => $application])->render();

        $fileName = 'application_' . $application->id . '_' . time() . '.pdf';
        $filePath = 'applications/' . $fileName;

        // Ensure temp directory exists
        if (!file_exists(storage_path('app/temp'))) {
            mkdir(storage_path('app/temp'), 0755, true);
        }

        // Generate PDF using Gpdf
        $pdfContent = Gpdf::generate($html);

        if (!Storage::disk('public')->exists('applications')) {
            Storage::disk('public')->makeDirectory('applications');
        }
        Storage::disk('public')->put($filePath, $pdfContent);

        return $filePath;
    }

    /**
     * Delete temporary PDF file
     *
     * @param string $filePath
     * @return void
     */
    public function deleteTempPdf(string $filePath): void
    {
        if (file_exists($filePath)) {
            unlink($filePath);
        }
    }
}
