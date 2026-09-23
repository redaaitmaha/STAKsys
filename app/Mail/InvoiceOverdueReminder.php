<?php

namespace App\Mail;

use App\Models\Invoice;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class InvoiceOverdueReminder extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public Invoice $invoice,
        public int $daysOverdue = 0,
    ) {
        $this->invoice->loadMissing('items', 'client.staff');
    }

    public function envelope(): Envelope
    {
        $agency = $this->invoice->client?->staff?->brand_name
            ?? config('app.name', 'STAK');

        return new Envelope(
            subject: 'Reminder: invoice '.$this->invoice->number.' is overdue',
            tags: ['invoice-overdue'],
            metadata: ['invoice_id' => (string) $this->invoice->id],
        );
    }

    public function content(): Content
    {
        return new Content(
            markdown: 'mail.invoice-overdue-reminder',
            with: [
                'invoice' => $this->invoice,
                'client' => $this->invoice->client,
                'daysOverdue' => $this->daysOverdue,
                'currency' => $this->invoice->currency_code,
                'balance' => $this->invoice->balance(),
                'payUrl' => route('portal.invoices.show', $this->invoice),
            ],
        );
    }
}
