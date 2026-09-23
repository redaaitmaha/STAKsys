<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use App\Support\StripeGateway;
use App\Support\StripePaymentRecorder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class StripeWebhookController extends Controller
{
    public function __invoke(Request $request): JsonResponse
    {
        $payload = $request->getContent();

        if (! StripeGateway::verifyWebhook($payload, $request->header('Stripe-Signature'))) {
            return response()->json(['error' => 'Invalid signature.'], 400);
        }

        $event = json_decode($payload, true);

        if (($event['type'] ?? null) !== 'checkout.session.completed') {
            return response()->json(['received' => true]);
        }

        $session = $event['data']['object'] ?? [];
        $invoiceId = $session['metadata']['invoice_id'] ?? $session['client_reference_id'] ?? null;

        $invoice = $invoiceId ? Invoice::withoutGlobalScope('owner')->find($invoiceId) : null;

        if (! $invoice) {
            // Acknowledge so Stripe stops retrying an event we can never use.
            return response()->json(['received' => true, 'skipped' => 'unknown_invoice']);
        }

        StripePaymentRecorder::record($invoice, $session);

        return response()->json(['received' => true]);
    }
}
