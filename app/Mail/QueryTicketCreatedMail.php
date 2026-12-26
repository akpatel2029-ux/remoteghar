<?php

namespace App\Mail;

use App\Models\Query;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class QueryTicketCreatedMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Query $queryRecord)
    {
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Support Ticket Generated [' . ($this->queryRecord->ticket_id ?? 'RG-TKT') . '] — Remote Ghar AI',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.query-ticket-created',
        );
    }
}
