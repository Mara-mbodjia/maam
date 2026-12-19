<?php

namespace App\Mail;

use App\Models\Demande;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Attachment;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class NouvelleDemandeMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Demande $demande) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: "Nouvelle demande d’avis {$this->demande->reference} : {$this->demande->motifLibelle()}",
            replyTo: [new Address($this->demande->email, $this->demande->nom)],
        );
    }

    public function content(): Content
    {
        return new Content(view: 'emails.nouvelle-demande');
    }

    public function attachments(): array
    {
        return $this->demande->photos->map(fn ($p, $i) => Attachment::fromStorageDisk('local', $p->path)
            ->as("{$this->demande->reference}-photo-".($i + 1).'.jpg')
            ->withMime('image/jpeg'))->all();
    }
}
