<?php

namespace App\Mail;

use App\Models\User;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class Pemberitahuan extends Mailable
{
    public function __construct(public User $user, public string $judul, public ?string $isi, public string $link) {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: $this->judul.' - Magang DIKP');
    }

    public function content(): Content
    {
        return new Content(view: 'mail.pemberitahuan');
    }
}
