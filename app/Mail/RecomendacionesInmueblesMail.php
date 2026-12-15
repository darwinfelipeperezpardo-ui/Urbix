<?php

namespace App\Mail;

use App\Models\Inmueble;
use App\Models\Usuario;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Collection;

class RecomendacionesInmueblesMail extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * @param  Collection<int, Inmueble>  $properties
     */
    public function __construct(
        public Usuario $cliente,
        public Collection $properties
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Urbix | Inmuebles recomendados según tus preferencias',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.recomendaciones',
        );
    }
}
