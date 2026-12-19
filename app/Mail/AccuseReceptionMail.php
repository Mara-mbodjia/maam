<?php

namespace App\Mail;

use App\Models\Demande;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class AccuseReceptionMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Demande $demande) {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: 'MAAM INGÉNIERIE : nous avons bien reçu votre demande');
    }

    public function content(): Content
    {
        return new Content(view: 'emails.accuse-reception');
    }
}
