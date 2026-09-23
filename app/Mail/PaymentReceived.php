<?php

namespace App\Mail;

use App\Models\Invoice;
use App\Models\Payment;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class PaymentReceived extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * @param  bool  $forClient  true → confirmation to the customer,
     *                           false → notification to the agency.
     */
    public function __construct(
        public Invoice $invoice,
        public Payment $payment,
        public bool $forClient = true,
    ) {
        $this->invoice->loadMissing('items', 'client.staff');
    }

    public function envelope(): Envelope
    {
        $subject = 'Payment received — invoice '.$this->invoice->number;

        return new Envelope(
            subject: $this->forClient ? $subject : '[Paid] '.$subject,
        );
    }

    public function content(): Content
    {
        return new Content(
            markdown: 'mail.payment-received',
            with: [
                'invoice' => $this->invoice,
                'payment' => $this->payment,
                'client' => $this->invoice->client,
                'forClient' => $this->forClient,
                'currency' => $this->invoice->currency_code,
                'balance' => $this->invoice->balance(),
                'invoiceUrl' => route('portal.invoices.show', $this->invoice),
            ],
        );
    }
}
