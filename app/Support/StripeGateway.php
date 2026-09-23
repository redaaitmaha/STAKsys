<?php

namespace App\Support;

use App\Models\Client;
use App\Models\Invoice;
use Illuminate\Support\Facades\Http;

/**
 * Minimal Stripe Checkout client.
 *
 * STAK only needs one endpoint — creating a hosted Checkout Session — so it
 * talks to Stripe's REST API directly instead of pulling in an SDK. That
 * keeps the dependency list short and lets payments be faked in tests.
 */
class StripeGateway
{
    public const API_BASE = 'https://api.stripe.com/v1';

    /**
     * True when a secret key is configured. Without it the portal falls back
     * to its sandbox checkout so the flow stays demoable.
     */
    public static function configured(): bool
    {
        return filled(config('services.stripe.secret'));
    }

    /**
     * Create a hosted Checkout Session for the invoice balance.
     *
     * @return array{id: string, url: string}
     */
    public static function createCheckoutSession(Invoice $invoice, Client $client, string $successUrl, string $cancelUrl): array
    {
        $response = Http::asForm()
            ->withToken(config('services.stripe.secret'))
            ->post(self::API_BASE.'/checkout/sessions', [
                'mode' => 'payment',
                'success_url' => $successUrl,
                'cancel_url' => $cancelUrl,
                'client_reference_id' => (string) $invoice->id,
                'customer_email' => $client->email,
                'metadata' => [
                    'invoice_id' => $invoice->id,
                    'client_id' => $client->id,
                ],
                'line_items' => [[
                    'quantity' => 1,
                    'price_data' => [
                        'currency' => strtolower($invoice->currency_code),
                        'unit_amount' => (int) round($invoice->balance() * 100),
                        'product_data' => [
                            'name' => 'Invoice '.$invoice->number,
                            'description' => $invoice->description ?: null,
                        ],
                    ],
                ]],
            ])
            ->throw()
            ->json();

        return ['id' => $response['id'], 'url' => $response['url']];
    }

    /**
     * Re-read a Checkout Session. Used on the success page as a safety net
     * for local setups where no webhook has been delivered yet.
     */
    public static function retrieveCheckoutSession(string $sessionId): ?array
    {
        if (! self::configured()) {
            return null;
        }

        $response = Http::withToken(config('services.stripe.secret'))
            ->get(self::API_BASE.'/checkout/sessions/'.$sessionId);

        return $response->successful() ? $response->json() : null;
    }

    /**
     * Verify the `Stripe-Signature` header against the webhook secret.
     */
    public static function verifyWebhook(string $payload, ?string $header): bool
    {
        $secret = config('services.stripe.webhook_secret');

        if (blank($secret) || blank($header)) {
            return false;
        }

        $timestamp = null;
        $signatures = [];

        foreach (explode(',', $header) as $part) {
            [$key, $value] = array_pad(explode('=', trim($part), 2), 2, null);

            if ($key === 't') {
                $timestamp = $value;
            } elseif ($key === 'v1') {
                $signatures[] = $value;
            }
        }

        if (! $timestamp || $signatures === []) {
            return false;
        }

        // Reject replays older than five minutes.
        if (abs(time() - (int) $timestamp) > 300) {
            return false;
        }

        $expected = hash_hmac('sha256', $timestamp.'.'.$payload, $secret);

        foreach ($signatures as $signature) {
            if (hash_equals($expected, (string) $signature)) {
                return true;
            }
        }

        return false;
    }
}
