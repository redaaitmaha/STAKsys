<?php

namespace Tests\Feature;

use App\Models\Client;
use App\Models\Invoice;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class InvoiceCreatorTest extends TestCase
{
    use RefreshDatabase;

    public function test_creator_page_renders_with_split_screen(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get(route('invoices.creator'));

        $response->assertOk();
        $html = $response->getContent();
        $this->assertStringContainsString('Invoice Creator', $html);
        $this->assertStringContainsString('invoiceCreator()', $html);
        $this->assertStringContainsString('creator-step', $html);
        $this->assertStringContainsString('preview-paper', $html);
        $this->assertStringContainsString('INVOICE', $html);
        $this->assertStringContainsString('Powered by', $html);
    }

    public function test_store_persists_full_flow_with_existing_client(): void
    {
        $user = User::factory()->create(['currency' => 'MAD']);
        $this->actingAs($user);

        $client = Client::create(['name' => 'Flow Co', 'email' => 'flow@co.ma']);

        $response = $this->actingAs($user)->post(route('invoices.creator.store'), [
            'client_id' => $client->id,
            'issue_date' => '2026-09-12',
            'due_date' => '',
            'items' => [
                ['description' => 'Design sprint', 'quantity' => '2', 'unit_price' => '1500'],
                ['description' => 'Hosting', 'quantity' => '1', 'unit_price' => '300'],
            ],
            'discount' => '200',
            'tax_rate' => '20',
            'currency' => 'MAD',
            'payment_method' => 'Crypto (USDT)',
            'payment_details' => 'USDT TRC-20 — TXv9wallet123',
            'payment_terms' => 'net_30',
            'notes' => 'Flow note',
        ]);

        $invoice = Invoice::where('client_id', $client->id)->first();

        $this->assertNotNull($invoice);
        $response->assertRedirect(route('invoices.show', $invoice));

        // numbering continues the INV-##### sequence
        $this->assertMatchesRegularExpression('/^INV-\d{5}$/', $invoice->number);
        $this->assertSame('draft', $invoice->status);

        // items persisted
        $this->assertCount(2, $invoice->items);

        // math: subtotal 3300 - discount 200 = 3100, +20% tax = 3720
        $this->assertSame(3300.0, $invoice->subtotal());
        $this->assertSame(200.0, $invoice->discountAmount());
        $this->assertSame(620.0, $invoice->taxAmount());
        $this->assertSame(3720.0, $invoice->total());
        $this->assertEquals(3720.0, (float) $invoice->amount);

        // payment info persisted
        $this->assertSame('Crypto (USDT)', $invoice->payment_method);
        $this->assertSame('USDT TRC-20 — TXv9wallet123', $invoice->payment_details);

        // net_30 derived due date
        $this->assertSame('2026-10-12', $invoice->due_date->toDateString());
    }

    public function test_store_creates_inline_client_with_billing_details(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post(route('invoices.creator.store'), [
            'client_id' => null,
            'new_client' => [
                'name' => 'Inline Client',
                'email' => 'inline@co.ma',
                'company' => 'Inline Co',
                'address' => '12 Rue des Artisans',
                'city' => 'Casablanca',
                'state' => 'Casablanca-Settat',
                'zip' => '20000',
                'tax_id' => 'ICE 001999888000012',
            ],
            'issue_date' => '2026-09-12',
            'items' => [
                ['description' => 'Logo', 'quantity' => '1', 'unit_price' => '4000'],
            ],
            'tax_rate' => '0',
            'currency' => 'MAD',
        ]);

        $client = Client::where('email', 'inline@co.ma')->first();

        $this->assertNotNull($client);
        $this->assertSame('Inline Client', $client->name);
        $this->assertSame('Inline Co', $client->company);
        $this->assertSame('12 Rue des Artisans', $client->address);
        $this->assertSame('Casablanca', $client->city);
        $this->assertSame('Casablanca-Settat', $client->state);
        $this->assertSame('20000', $client->zip);
        $this->assertSame('ICE 001999888000012', $client->tax_id);

        $invoice = Invoice::where('client_id', $client->id)->first();
        $this->assertNotNull($invoice);
        $this->assertSame(4000.0, (float) $invoice->amount);
        $response->assertRedirect(route('invoices.show', $invoice));
    }

    public function test_store_requires_items(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post(route('invoices.creator.store'), [
            'issue_date' => '2026-09-12',
            'items' => [],
        ]);

        $response->assertSessionHasErrors('items');
    }

    public function test_creator_requires_authentication(): void
    {
        $this->get(route('invoices.creator'))->assertRedirect(route('login'));
    }

    public function test_creator_preselects_client_from_query_string(): void
    {
        $user = User::factory()->create();
        $client = $user->clients()->create(['name' => 'Linked Co', 'email' => 'linked@co.ma']);

        $response = $this->actingAs($user)->get(route('invoices.creator', ['client' => $client->slug]));

        $response->assertOk();
        // the wizard boots with that client selected on both the combobox and
        // the Alpine state, so the live preview is populated immediately
        $this->assertStringContainsString("clientId: '{$client->id}'", $response->getContent());
    }

    public function test_simple_create_page_is_retired(): void
    {
        // invoices are authored in the wizard only: the simple create page and
        // its store route now live under the creator flow
        $user = User::factory()->create();

        $this->actingAs($user)->get('/invoices/create')->assertNotFound();
    }
}
