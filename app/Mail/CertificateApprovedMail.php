<?php

namespace App\Mail;

use App\Models\Certification;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class CertificateApprovedMail extends Mailable
{
    use Queueable, SerializesModels;

    public string $recipientName;

    public function __construct(public Certification $certification)
    {
        $this->recipientName = $certification->applicant_name
            ?? ($certification->user->name ?? 'Candidate');
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Congratulations! Your Remote Ghar AI Certificate is Approved',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.certificate-approved',
        );
    }

    public function attachments(): array
    {
        $pdfBinary = \Barryvdh\DomPDF\Facade\Pdf::loadView('emails.certificate-attachment', [
            'certification' => $this->certification,
            'recipientName' => $this->recipientName,
        ])->setPaper('a4', 'landscape')->output();

        return [
            Attachment::fromData(
                fn () => $pdfBinary,
                'RemoteGharAI-Certificate-' . ($this->certification->certificate_code ?? $this->certification->id) . '.pdf'
            )->withMime('application/pdf'),
        ];
    }
}
