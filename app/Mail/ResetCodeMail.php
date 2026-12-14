<?php

namespace App\Mail;

use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class ResetCodeMail extends Mailable
{
    public function __construct(public string $code, public int $minutes = 15)
    {
    }

    public function envelope(): Envelope
    {
        return new Envelope(subject: 'Kode atur ulang kata sandi Microjob');
    }

    public function content(): Content
    {
        return new Content(text: 'emails.reset-code');
    }
}
