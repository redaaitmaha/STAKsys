<?php

namespace App\Mail;

use App\Models\Invoice;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class InvoiceCreated extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Invoice $invoice)
    {
        $this->invoice->loadMissing('items', 'client.staff');
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Invoice '.$this->invoice->number.' from '.$this->agencyName(),
        );
    }

    public function content(): Content
    {
        return new Content(
            markdown: 'mail.invoice-created',
            with: [
                'invoice' => $this->invoice,
                'client' => $this->invoice->client,
                'agency' => $this->agencyName(),
                'payUrl' => route('portal.invoices.show', $this->invoice),
                'currency' => $this->invoice->currency_code,
            ],
        );
    }

    private function agencyName(): string
    {
        return $this->invoice->client?->staff?->brand_name
            ?? $this->invoice->client?->staff?->name
            ?? config('app.name', 'STAK');
    }
}
