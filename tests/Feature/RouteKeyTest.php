<?php

namespace Tests\Feature;

use App\Models\Client;
use App\Models\Invoice;
use App\Models\Payment;
use App\Models\Project;
use App\Models\User;
use App\Support\ConversationStarter;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Route keys are part of the public surface: they end up in browser history,
 * in emails that are already sitting in inboxes, and in anything a customer
 * copies out of the address bar. These tests pin the contract.
 */
class RouteKeyTest extends TestCase
{
    use RefreshDatabase;

    private User $agency;

    private Client $client;

    private Project $project;

    private Invoice $invoice;

    protected function setUp(): void
    {
        parent::setUp();

        $this->agency = User::factory()->create();
        $this->actingAs($this->agency);

        $this->client = Client::create(['name' => 'Antlr Express', 'email' => 'antlr@example.com']);
        $this->project = Project::create([
            'client_id' => $this->client->id,
            'name' => 'Brand Identity',
            'status' => 'active',
        ]);
        $this->invoice = Invoice::create([
            'client_id' => $this->client->id,
            'number' => 'INV-00042',
            'status' => Invoice::STATUS_SENT,
            'issue_date' => today(),
            'due_date' => today()->addWeek(),
            'amount' => 500.00,
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | Route keys
    |--------------------------------------------------------------------------
    */

    public function test_clients_and_projects_get_readable_slugs(): void
    {
        $this->assertSame('antlr-express', $this->client->slug);
        $this->assertSame('brand-identity', $this->project->slug);

        $this->assertSame('slug', $this->client->getRouteKeyName());
        $this->assertSame('slug', $this->project->getRouteKeyName());

        $this->assertSame(url('/clients/antlr-express'), route('clients.show', $this->client));
        $this->assertSame(url('/projects/brand-identity'), route('projects.show', $this->project));
    }

    public function test_a_renamed_client_keeps_the_slug_it_was_given(): void
    {
        $this->client->update(['name' => 'Antlr Express Ltd']);

        $this->assertSame('antlr-express', $this->client->fresh()->slug);
    }

    public function test_slugs_are_unique_across_accounts(): void
    {
        $otherUser = User::factory()->create();

        $this->actingAs($otherUser);
        $duplicate = Client::create(['name' => 'Antlr Express', 'email' => 'other@example.com']);

        $this->assertSame('antlr-express', $this->client->slug);
        $this->assertNotSame($this->client->slug, $duplicate->slug);
        $this->assertStringStartsWith('antlr-express-', $duplicate->slug);
    }

    public function test_a_name_that_is_only_digits_still_produces_a_usable_slug(): void
    {
        $client = Client::create(['name' => '2024', 'email' => 'digits@example.com']);

        $this->assertFalse(is_numeric($client->slug));
        $this->assertSame('clients-2024', $client->slug);
    }

    public function test_invoices_are_addressed_by_their_number(): void
    {
        $this->assertSame('number', $this->invoice->getRouteKeyName());
        $this->assertSame(url('/invoices/INV-00042'), route('invoices.show', $this->invoice));
        $this->assertSame(url('/invoices/INV-00042/pdf'), route('invoices.pdf', $this->invoice));
    }

    public function test_payments_and_conversations_use_uuids(): void
    {
        $payment = Payment::create([
            'invoice_id' => $this->invoice->id,
            'amount' => 100.00,
            'paid_on' => today(),
        ]);

        $conversation = ConversationStarter::forClient($this->agency, $this->client);

        $this->assertSame('uuid', $payment->getRouteKeyName());
        $this->assertSame('uuid', $conversation->getRouteKeyName());
        $this->assertNotNull($payment->uuid);
        $this->assertNotNull($conversation->uuid);

        // Asserted against the trailing path segment rather than a bare
        // "/{id}" substring: a v4 uuid starting with the record's id (e.g. a
        // uuid beginning "1" for id 1) made the old assertion fail ~1 run in
        // 16. Ending the URL with the uuid also proves the id is not used.
        $this->assertStringEndsWith('/'.$payment->uuid, route('payments.show', $payment));
        $this->assertStringEndsWith('/'.$conversation->uuid, route('messages.show', $conversation));
        $this->assertStringNotContainsString('/'.$payment->id.'/', route('payments.show', $payment).'/');
        $this->assertStringNotContainsString('/'.$conversation->id.'/', route('messages.show', $conversation).'/');
    }

    public function test_messages_carry_a_uuid(): void
    {
        $conversation = ConversationStarter::forClient($this->agency, $this->client);

        $message = $conversation->messages()->create([
            'sender_type' => User::class,
            'sender_id' => $this->agency->id,
            'body' => 'Hello',
        ]);

        $this->assertNotNull($message->uuid);
        $this->assertNotSame($message->uuid, $conversation->uuid);
    }

    /*
    |--------------------------------------------------------------------------
    | The new URLs resolve
    |--------------------------------------------------------------------------
    */

    public function test_the_new_keyed_urls_render(): void
    {
        $conversation = ConversationStarter::forClient($this->agency, $this->client);
        $payment = Payment::create([
            'invoice_id' => $this->invoice->id,
            'amount' => 100.00,
            'paid_on' => today(),
        ]);

        $this->get(route('clients.show', $this->client))->assertOk();
        $this->get(route('projects.show', $this->project))->assertOk();
        $this->get(route('invoices.show', $this->invoice))->assertOk();
        $this->get(route('payments.show', $payment))->assertOk();
        $this->get(route('messages.show', $conversation))->assertOk();
    }

    /*
    |--------------------------------------------------------------------------
    | Legacy numeric URLs still resolve
    |--------------------------------------------------------------------------
    */

    public function test_legacy_agency_urls_redirect_to_the_new_ones(): void
    {
        $conversation = ConversationStarter::forClient($this->agency, $this->client);
        $payment = Payment::create([
            'invoice_id' => $this->invoice->id,
            'amount' => 100.00,
            'paid_on' => today(),
        ]);

        $this->legacy('/clients/'.$this->client->id, route('clients.show', $this->client));
        $this->legacy('/clients/'.$this->client->id.'/edit', route('clients.edit', $this->client));
        $this->legacy('/projects/'.$this->project->id, route('projects.show', $this->project));
        $this->legacy('/projects/'.$this->project->id.'/edit', route('projects.edit', $this->project));
        $this->legacy('/invoices/'.$this->invoice->id, route('invoices.show', $this->invoice));
        $this->legacy('/invoices/'.$this->invoice->id.'/edit', route('invoices.edit', $this->invoice));
        $this->legacy('/invoices/'.$this->invoice->id.'/pdf', route('invoices.pdf', $this->invoice));
        $this->legacy('/payments/'.$payment->id, route('payments.show', $payment));
        $this->legacy('/payments/'.$payment->id.'/edit', route('payments.edit', $payment));
        $this->legacy('/messages/'.$conversation->id, route('messages.show', $conversation));
    }

    public function test_legacy_links_keep_their_query_string(): void
    {
        $this->get('/invoices/'.$this->invoice->id.'?from=email')
            ->assertStatus(301)
            ->assertRedirect(route('invoices.show', $this->invoice).'?from=email');
    }

    public function test_legacy_portal_urls_redirect_to_the_new_ones(): void
    {
        $conversation = ConversationStarter::forClient($this->agency, $this->client);

        $this->actingAs($this->client, 'client');

        $this->legacy('/portal/invoices/'.$this->invoice->id, route('portal.invoices.show', $this->invoice));
        $this->legacy('/portal/invoices/'.$this->invoice->id.'/paid', route('portal.invoices.paid', $this->invoice));
        $this->legacy('/portal/messages/'.$conversation->id, route('portal.messages.show', $conversation));
    }

    public function test_legacy_urls_cannot_reach_another_accounts_records(): void
    {
        $intruder = User::factory()->create();

        $this->actingAs($intruder);

        $this->get('/clients/'.$this->client->id)->assertNotFound();
        $this->get('/projects/'.$this->project->id)->assertNotFound();
        $this->get('/invoices/'.$this->invoice->id)->assertNotFound();
    }

    public function test_legacy_urls_require_authentication(): void
    {
        auth()->logout();

        $this->get('/clients/'.$this->client->id)->assertRedirect(route('login'));
        $this->get('/invoices/'.$this->invoice->id)->assertRedirect(route('login'));
    }

    /*
    |--------------------------------------------------------------------------
    | Portal home
    |--------------------------------------------------------------------------
    */

    public function test_the_portal_home_is_the_root_and_the_old_path_redirects(): void
    {
        $this->actingAs($this->client, 'client');

        $this->assertSame(url('/portal'), route('portal.dashboard'));

        $this->get('/portal')->assertOk();
        $this->legacy('/portal/dashboard', route('portal.dashboard'));
    }

    public function test_the_old_client_prefixed_urls_still_resolve(): void
    {
        $this->get('/client/login')->assertRedirect(route('portal.login'));
        $this->get('/client')->assertRedirect(route('portal.login'));

        $this->actingAs($this->client, 'client');

        $this->get('/client/dashboard')->assertRedirect(route('portal.dashboard'));
        $this->get('/client/invoices')->assertRedirect(route('portal.invoices.index'));
    }

    private function legacy(string $from, string $to): void
    {
        $this->get($from)
            ->assertStatus(301)
            ->assertRedirect($to);
    }
}
