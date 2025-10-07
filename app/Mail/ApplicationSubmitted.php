<?php

namespace App\Mail;

use App\Models\Application;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ApplicationSubmitted extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     */
    public function __construct(
        public Application $application,
        public string $pdfPath,
        public array $uploadedFiles
    ) {
        //
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'New Application Submitted - ' . $this->application->user->name,
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.application-submitted',
            with: [
                'application' => $this->application,
            ]
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        $attachments = [];

        // Attach the PDF
        $attachments[] = Attachment::fromPath($this->pdfPath)
            ->as('application_details.pdf')
            ->withMime('application/pdf');

        // Attach uploaded files
        foreach ($this->uploadedFiles as $file) {
            if (isset($file['path'])) {
                $fullPath = storage_path('app/public/' . $file['path']);
                if (file_exists($fullPath)) {
                    $attachments[] = Attachment::fromPath($fullPath)
                        ->as($file['original_name'])
                        ->withMime($file['mime_type']);
                }
            }
        }

        return $attachments;
    }
}
