<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class TranscriptionClientDeliveryMail extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * @param array<int, array{name:string,content:string,mime:string}> $jsonAttachments
     */
    public function __construct(
        public string $subjectLine,
        public ?string $clientName,
        public ?string $customMessage,
        public array $items,
        public string $sentAtIst,
        public array $jsonAttachments = [],
    ) {
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: $this->subjectLine,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.transcription-client-delivery',
            with: [
                'subjectLine' => $this->subjectLine,
                'clientName' => $this->clientName,
                'customMessage' => $this->customMessage,
                'items' => $this->items,
                'sentAtIst' => $this->sentAtIst,
            ],
        );
    }

    public function attachments(): array
    {
        $list = [];
        foreach ($this->jsonAttachments as $att) {
            if (!empty($att['name']) && isset($att['content'])) {
                $list[] = Attachment::fromData(
                    fn () => $att['content'],
                    $att['name']
                )->withMime($att['mime'] ?? 'application/json');
            }
        }
        return $list;
    }
}
