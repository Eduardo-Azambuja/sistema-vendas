<?php

namespace App\Mail;

use App\Models\Venda;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class VendaRealizada extends Mailable
{
    public function __construct(public Venda $venda) {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: 'Dados da sua compra - documento ' . $this->venda->documento);
    }

    public function content(): Content
    {
        return new Content(view: 'emails.venda');
    }
}
