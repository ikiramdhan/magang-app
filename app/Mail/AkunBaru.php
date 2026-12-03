<?php

namespace App\Mail;

use App\Models\User;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class AkunBaru extends Mailable
{
    public function __construct(public User $user, public string $link, public int $berlakuHari) {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: 'Akun Magang DIKP kamu sudah dibuat');
    }

    public function content(): Content
    {
        return new Content(view: 'mail.akun_baru');
    }
}
