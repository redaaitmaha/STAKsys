<?php

namespace App\Support;

use App\Mail\PaymentReceived;
use App\Models\Invoice;
use App\Models\Payment;
use Illuminate\Support\Facades\Mail;

class StripePaymentRecorder
{
    /**
     * Book a Checkout Session against its invoice.
     *
     * Keyed on the session id, so a retried webhook (Stripe retries for up
     * to three days) or the success-page reconciliation can both call this
     * without ever double-charging the ledger.
     */
    public static function record(Invoice $invoice, array $session): ?Payment
    {
        $sessionId = $session['id'] ?? null;

        if (blank($sessionId)) {
            return null;
        }

        $amount = isset($session['amount_total'])
            ? round(((int) $session['amount_total']) / 100, 2)
            : $invoice->balance();

        if ($amount <= 0) {
            return null;
        }

        $payment = Payment::withoutGlobalScope('owner')->firstOrCreate(
            ['stripe_session_id' => $sessionId],
            [
                'user_id' => $invoice->user_id,
                'invoice_id' => $invoice->id,
                'amount' => $amount,
                'paid_on' => today(),
                'method' => 'stripe',
                'notes' => 'Stripe Checkout session '.$sessionId,
            ],
        );

        $invoice->syncStatus();

        if ($payment->wasRecentlyCreated) {
            static::notify($invoice, $payment);
        }

        return $payment;
    }

    /**
     * Book a sandbox payment so the portal flow can be exercised end to end
     * before Stripe keys exist. Never reachable when Stripe is configured or
     * when the sandbox flag is off.
     */
    public static function recordSandbox(Invoice $invoice): ?Payment
    {
        $amount = round($invoice->balance(), 2);

        if ($amount <= 0) {
            return null;
        }

        $payment = Payment::withoutGlobalScope('owner')->create([
            'user_id' => $invoice->user_id,
            'invoice_id' => $invoice->id,
            'amount' => $amount,
            'paid_on' => today(),
            'method' => 'sandbox',
            'notes' => 'Sandbox payment — Stripe is not configured.',
        ]);

        $invoice->syncStatus();
        static::notify($invoice, $payment);

        return $payment;
    }

    protected static function notify(Invoice $invoice, Payment $payment): void
    {
        $invoice->loadMissing('client.staff');
        $client = $invoice->client;

        if ($client && filled($client->email)) {
            Mail::to($client->email)->send(new PaymentReceived($invoice, $payment, forClient: true));
        }

        $agency = $client?->staff ?? $invoice->user;

        if ($agency && filled($agency->email)) {
            Mail::to($agency->email)->send(new PaymentReceived($invoice, $payment, forClient: false));
        }
    }
}
