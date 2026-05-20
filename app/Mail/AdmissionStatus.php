<?php

namespace App\Mail;

use App\Models\Admission;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class AdmissionStatus extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public Admission $admission
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Estado de tu solicitud de admisión - Escuela',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.admission-status',
        );
    }
}