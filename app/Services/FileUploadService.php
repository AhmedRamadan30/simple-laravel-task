<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class FileUploadService
{
    /**
     * Upload multiple files
     *
     * @param array $files
     * @return array
     */
    public function uploadFiles(array $files): array
    {
        $uploadedFiles = [];

        foreach ($files as $file) {
            if ($file instanceof UploadedFile) {
                $path = $file->store('applications', 'public');
                $uploadedFiles[] = [
                    'original_name' => $file->getClientOriginalName(),
                    'path' => $path,
                    'size' => $file->getSize(),
                    'mime_type' => $file->getMimeType(),
                ];
            }
        }

        return $uploadedFiles;
    }

    /**
     * Delete files
     *
     * @param array $files
     * @return void
     */
    public function deleteFiles(array $files): void
    {
        foreach ($files as $file) {
            if (isset($file['path']) && Storage::disk('public')->exists($file['path'])) {
                Storage::disk('public')->delete($file['path']);
            }
        }
    }

    /**
     * Get file full path
     *
     * @param string $path
     * @return string
     */
    public function getFilePath(string $path): string
    {
        return Storage::disk('public')->path($path);
    }
}
