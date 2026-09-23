<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Models\Client;
use App\Models\Invoice;
use App\Support\StripeGateway;
use App\Support\StripePaymentRecorder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class InvoiceController extends Controller
{
    public function index(): View
    {
        $client = $this->client();

        return view('portal.invoices.index', [
            'client' => $client,
            'invoices' => Invoice::query()
                ->forClient($client)
                ->orderByDesc('issue_date')
                ->get(),
        ]);
    }

    public function show(Invoice $invoice): View
    {
        $this->authorizeInvoice($invoice);

        return view('portal.invoices.show', [
            'client' => $this->client(),
            'invoice' => $invoice->load('items', 'payments'),
        ]);
    }

    /**
     * Send the client to Stripe Checkout for the outstanding balance.
     */
    public function pay(Invoice $invoice): RedirectResponse
    {
        $this->authorizeInvoice($invoice);

        if (! $invoice->isPayable()) {
            return back()->with('toast', [
                'message' => 'Invoice '.$invoice->number.' has nothing left to pay.',
                'variant' => 'error',
            ]);
        }

        if (StripeGateway::configured()) {
            $session = StripeGateway::createCheckoutSession(
                $invoice,
                $this->client(),
                route('portal.invoices.paid', ['invoice' => $invoice, 'session_id' => '{CHECKOUT_SESSION_ID}']),
                route('portal.invoices.show', $invoice),
            );

            return redirect()->away($session['url']);
        }

        if (config('stax.payments.sandbox')) {
            StripePaymentRecorder::recordSandbox($invoice);

            return redirect()->route('portal.invoices.paid', $invoice)->with('toast', [
                'message' => 'Sandbox payment recorded — Stripe is not configured yet.',
                'variant' => 'success',
            ]);
        }

        return back()->with('toast', [
            'message' => 'Online payment is not available yet. Please contact your agency.',
            'variant' => 'error',
        ]);
    }

    /**
     * Where Stripe returns the client after a successful checkout.
     */
    public function paid(Invoice $invoice): View|RedirectResponse
    {
        $this->authorizeInvoice($invoice);

        $sessionId = request('session_id');

        // The webhook is the source of truth, but reconcile here too so a
        // local setup with no webhook tunnel still settles the invoice.
        if ($sessionId && StripeGateway::configured() && $invoice->balance() > 0) {
            $session = StripeGateway::retrieveCheckoutSession($sessionId);

            if ($session && ($session['payment_status'] ?? null) === 'paid') {
                StripePaymentRecorder::record($invoice, $session);
                $invoice->refresh();
            }
        }

        return view('portal.invoices.paid', [
            'client' => $this->client(),
            'invoice' => $invoice,
        ]);
    }

    private function client(): Client
    {
        return Auth::guard('client')->user();
    }

    private function authorizeInvoice(Invoice $invoice): void
    {
        abort_unless($invoice->client_id === $this->client()->id, 403);
    }
}
