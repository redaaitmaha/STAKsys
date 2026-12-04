<?php

namespace Tests\Feature;

use App\Models\Client;
use App\Models\Conversation;
use App\Models\Invoice;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class PortalTest extends TestCase
{
    use RefreshDatabase;

    private User $agency;

    private Client $client;

    private Invoice $invoice;

    protected function setUp(): void
    {
        parent::setUp();

        $this->agency = User::factory()->create();
        $this->client = Client::create([
            'user_id' => $this->agency->id,
            'name' => 'Acme Corp',
            'email' => 'acme@example.com',
            'password' => 'password123',
        ]);

        $this->invoice = Invoice::create([
            'user_id' => $this->agency->id,
            'client_id' => $this->client->id,
            'number' => 'INV-10001',
            'status' => Invoice::STATUS_SENT,
            'issue_date' => today()->subWeek(),
            'due_date' => today()->addWeek(),
            'amount' => 500.00,
        ]);
    }

    public function test_guests_are_redirected_to_the_portal_login(): void
    {
        $this->get(route('portal.dashboard'))->assertRedirect(route('portal.login'));
        $this->get(route('portal.invoices.index'))->assertRedirect(route('portal.login'));
        $this->get(route('portal.messages.index'))->assertRedirect(route('portal.login'));
    }

    public function test_the_old_client_urls_redirect_to_the_portal(): void
    {
        $this->get('/client/login')->assertRedirect(route('portal.login'));
        $this->get('/client')->assertRedirect(route('portal.login'));
        $this->get('/client/dashboard')->assertRedirect(route('portal.dashboard'));
        $this->get('/client/messages')->assertRedirect(route('portal.messages.index'));
    }

    public function test_a_client_can_sign_in(): void
    {
        $this->post(route('portal.login.store'), [
            'email' => 'acme@example.com',
            'password' => 'password123',
        ])->assertRedirect(route('portal.dashboard'));

        $this->assertAuthenticatedAs($this->client, 'client');
    }

    public function test_an_invalid_password_is_rejected(): void
    {
        $this->post(route('portal.login.store'), [
            'email' => 'acme@example.com',
            'password' => 'nope',
        ])->assertSessionHasErrors('email');

        $this->assertGuest('client');
    }

    public function test_the_dashboard_only_shows_the_clients_own_records(): void
    {
        $otherClient = Client::create([
            'user_id' => $this->agency->id,
            'name' => 'Globex',
            'email' => 'globex@example.com',
            'password' => 'password123',
        ]);

        $foreignInvoice = Invoice::create([
            'user_id' => $this->agency->id,
            'client_id' => $otherClient->id,
            'number' => 'INV-99999',
            'status' => Invoice::STATUS_SENT,
            'issue_date' => today(),
            'due_date' => today()->addWeek(),
            'amount' => 999.00,
        ]);

        $this->actingAs($this->client, 'client')
            ->get(route('portal.dashboard'))
            ->assertOk()
            ->assertSee('INV-10001')
            ->assertDontSee('INV-99999');
    }

    public function test_a_client_cannot_open_another_clients_invoice(): void
    {
        $otherClient = Client::create([
            'user_id' => $this->agency->id,
            'name' => 'Globex',
            'email' => 'globex@example.com',
            'password' => 'password123',
        ]);

        $foreignInvoice = Invoice::create([
            'user_id' => $this->agency->id,
            'client_id' => $otherClient->id,
            'number' => 'INV-99999',
            'status' => Invoice::STATUS_SENT,
            'issue_date' => today(),
            'due_date' => today()->addWeek(),
            'amount' => 999.00,
        ]);

        // A 404 rather than a 403: invoices are addressed by number now and
        // numbers are only unique per agency, so binding resolves inside the
        // signed-in client's own records — a foreign invoice simply is not
        // there. (It also stops the portal confirming which numbers exist.)
        $this->actingAs($this->client, 'client')
            ->get(route('portal.invoices.show', $foreignInvoice))
            ->assertNotFound();
    }

    public function test_an_invoice_is_addressed_by_its_number_not_its_id(): void
    {
        $this->assertSame('number', $this->invoice->getRouteKeyName());

        $this->assertSame(
            url('/portal/invoices/'.$this->invoice->number),
            route('portal.invoices.show', $this->invoice),
        );

        $this->actingAs($this->client, 'client')
            ->get('/portal/invoices/'.$this->invoice->id)
            ->assertRedirect(route('portal.invoices.show', $this->invoice));
    }

    public function test_pay_now_redirects_to_a_stripe_checkout_session(): void
    {
        config()->set('services.stripe.secret', 'sk_test_123');

        Http::fake([
            'api.stripe.com/*' => Http::response([
                'id' => 'cs_test_abc',
                'url' => 'https://checkout.stripe.com/c/pay/cs_test_abc',
            ]),
        ]);

        $this->actingAs($this->client, 'client')
            ->post(route('portal.invoices.pay', $this->invoice))
            ->assertRedirect('https://checkout.stripe.com/c/pay/cs_test_abc');

        Http::assertSent(function ($request) {
            $data = $request->data();
            $unitAmount = $data['line_items'][0]['price_data']['unit_amount'] ?? null;

            return str_contains($request->url(), 'checkout/sessions')
                && (int) $unitAmount === 50000
                && ($data['metadata']['invoice_id'] ?? null) == $this->invoice->id;
        });
    }

    public function test_paying_without_stripe_configured_and_without_sandbox_is_refused(): void
    {
        config()->set('services.stripe.secret', null);
        config()->set('stax.payments.sandbox', false);

        $this->actingAs($this->client, 'client')
            ->post(route('portal.invoices.pay', $this->invoice))
            ->assertRedirect();

        $this->assertSame(0, Payment::withoutGlobalScope('owner')->count());
        $this->assertSame(Invoice::STATUS_SENT, $this->invoice->fresh()->status);
    }

    public function test_the_sandbox_flow_settles_the_invoice(): void
    {
        config()->set('services.stripe.secret', null);
        config()->set('stax.payments.sandbox', true);

        $this->actingAs($this->client, 'client')
            ->post(route('portal.invoices.pay', $this->invoice))
            ->assertRedirect(route('portal.invoices.paid', $this->invoice));

        $this->assertSame(Invoice::STATUS_PAID, $this->invoice->fresh()->status);
        $this->assertSame(1, Payment::withoutGlobalScope('owner')->count());
    }

    public function test_the_webhook_records_a_payment_exactly_once(): void
    {
        config()->set('services.stripe.secret', 'sk_test_123');
        config()->set('services.stripe.webhook_secret', 'whsec_test');

        $payload = json_encode([
            'type' => 'checkout.session.completed',
            'data' => [
                'object' => [
                    'id' => 'cs_test_webhook_1',
                    'amount_total' => 50000,
                    'currency' => 'mad',
                    'payment_status' => 'paid',
                    'client_reference_id' => (string) $this->invoice->id,
                    'metadata' => ['invoice_id' => (string) $this->invoice->id, 'client_id' => (string) $this->client->id],
                ],
            ],
        ]);

        $headers = $this->stripeSignature($payload, 'whsec_test');

        $this->call('POST', route('stripe.webhook'), [], [], [], $headers, $payload)->assertOk();

        // Stripe retries; a second delivery must not double-book the payment.
        $this->call('POST', route('stripe.webhook'), [], [], [], $headers, $payload)->assertOk();

        $this->assertSame(1, Payment::withoutGlobalScope('owner')->count());
        $this->assertSame(Invoice::STATUS_PAID, $this->invoice->fresh()->status);
        $this->assertSame('500.00', Payment::withoutGlobalScope('owner')->first()->amount);
    }

    public function test_the_webhook_rejects_an_invalid_signature(): void
    {
        config()->set('services.stripe.webhook_secret', 'whsec_test');

        $payload = json_encode(['type' => 'checkout.session.completed', 'data' => ['object' => []]]);

        $this->call('POST', route('stripe.webhook'), [], [], [], [
            'CONTENT_TYPE' => 'application/json',
            'HTTP_STRIPE_SIGNATURE' => 't='.time().',v1=deadbeef',
        ], $payload)->assertStatus(400);

        $this->assertSame(0, Payment::withoutGlobalScope('owner')->count());
    }

    public function test_reconciliation_requires_a_paid_receipt_matching_the_invoice_and_client(): void
    {
        $session = [
            'id' => 'cs_test_receipt',
            'currency' => 'mad',
            'payment_status' => 'paid',
            'amount_total' => 50000,
            'client_reference_id' => (string) $this->invoice->id,
            'metadata' => ['invoice_id' => (string) $this->invoice->id, 'client_id' => (string) $this->client->id],
        ];

        foreach ([
            ['metadata' => ['invoice_id' => 'other']],
            ['metadata' => ['client_id' => 'other']],
            ['client_reference_id' => 'other'],
            ['currency' => 'eur'],
            ['payment_status' => 'unpaid'],
            ['amount_total' => null],
        ] as $change) {
            $receipt = array_replace_recursive($session, $change);
            $this->assertNull(\App\Support\StripePaymentRecorder::record($this->invoice, $receipt));
        }

        $this->assertDatabaseCount('payments', 0);
        $this->assertSame(Invoice::STATUS_SENT, $this->invoice->fresh()->status);
    }

    public function test_the_portal_shows_an_empty_messages_state(): void
    {
        $this->actingAs($this->client, 'client')
            ->get(route('portal.messages.index'))
            ->assertOk()
            ->assertSee('No conversations yet');
    }

    public function test_the_portal_only_exposes_the_clients_own_conversations(): void
    {
        $conversation = Conversation::create([
            'subject' => 'Mine',
            'conversationable_type' => Client::class,
            'conversationable_id' => $this->client->id,
            'last_message_at' => now(),
        ]);
        $conversation->participants()->create(['user_id' => $this->agency->id, 'role' => 'agency']);
        $conversation->participants()->create(['client_id' => $this->client->id, 'role' => 'client']);

        $otherClient = Client::create([
            'user_id' => $this->agency->id,
            'name' => 'Globex',
            'email' => 'globex@example.com',
            'password' => 'password123',
        ]);
        $foreign = Conversation::create([
            'subject' => 'Theirs',
            'conversationable_type' => Client::class,
            'conversationable_id' => $otherClient->id,
            'last_message_at' => now(),
        ]);
        $foreign->participants()->create(['user_id' => $this->agency->id, 'role' => 'agency']);
        $foreign->participants()->create(['client_id' => $otherClient->id, 'role' => 'client']);

        $this->actingAs($this->client, 'client')
            ->get(route('portal.messages.index'))
            ->assertOk()
            ->assertSee('Mine')
            ->assertDontSee('Theirs');

        $this->actingAs($this->client, 'client')
            ->get(route('portal.messages.show', $foreign))
            ->assertForbidden();
    }

    public function test_a_client_can_reply_in_their_thread(): void
    {
        $conversation = Conversation::create([
            'subject' => 'Mine',
            'conversationable_type' => Client::class,
            'conversationable_id' => $this->client->id,
            'last_message_at' => now(),
        ]);
        $conversation->participants()->create(['user_id' => $this->agency->id, 'role' => 'agency']);
        $conversation->participants()->create(['client_id' => $this->client->id, 'role' => 'client']);

        $this->actingAs($this->client, 'client')
            ->postJson(route('portal.messages.store'), [
                'conversation_id' => $conversation->id,
                'body' => 'Thanks, looking at it now.',
            ])
            ->assertOk()
            ->assertJsonPath('message.is_agency', false)
            ->assertJsonPath('message.sender_id', $this->client->id);

        $this->assertDatabaseHas('messages', [
            'conversation_id' => $conversation->id,
            'sender_type' => Client::class,
            'sender_id' => $this->client->id,
        ]);
    }

    private function stripeSignature(string $payload, string $secret): array
    {
        $timestamp = time();

        return [
            'CONTENT_TYPE' => 'application/json',
            'HTTP_STRIPE_SIGNATURE' => 't='.$timestamp.',v1='.hash_hmac('sha256', $timestamp.'.'.$payload, $secret),
        ];
    }
}
