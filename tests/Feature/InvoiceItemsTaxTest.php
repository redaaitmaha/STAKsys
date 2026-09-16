<?php

namespace Tests\Feature;

use App\Models\Client;
use App\Models\Invoice;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class InvoiceItemsTaxTest extends TestCase
{
    use RefreshDatabase;

    private function makeClient(): Client
    {
        return Client::create([
            'user_id' => auth()->id() ?? User::factory()->create()->id,
            'name' => 'Acme Corp',
            'email' => 'acme@example.com',
        ]);
    }

    private function makeInvoice(Client $client, array $attributes = []): Invoice
    {
        return Invoice::create(array_merge([
            'user_id' => $client->user_id,
            'client_id' => $client->id,
            'number' => 'INV-'.str_pad((string) Invoice::count() + 1, 5, '0', STR_PAD_LEFT),
            'status' => Invoice::STATUS_SENT,
            'issue_date' => today(),
            'due_date' => today()->addDays(14),
            'amount' => 1000.00,
        ], $attributes));
    }

    public function test_line_item_total_is_quantity_times_price(): void
    {
        $invoice = $this->makeInvoice($this->makeClient());

        $item = $invoice->items()->create([
            'description' => 'Design retainer',
            'quantity' => 2.5,
            'unit_price' => 400.00,
            'sort_order' => 0,
        ]);

        $this->assertSame(1000.00, $item->total());
    }

    public function test_invoice_math_with_multiple_items_and_tax(): void
    {
        $invoice = $this->makeInvoice($this->makeClient(), ['tax_rate' => 20]);

        $invoice->items()->createMany([
            ['description' => 'Logo design', 'quantity' => 1, 'unit_price' => 500.00, 'sort_order' => 0],
            ['description' => 'Business cards', 'quantity' => 200, 'unit_price' => 1.50, 'sort_order' => 1],
        ]);

        $this->assertSame(800.00, $invoice->subtotal());
        $this->assertSame(160.00, $invoice->taxAmount());
        $this->assertSame(960.00, $invoice->total());

        $invoice->recalculate();
        $this->assertEquals(960.00, (float) $invoice->fresh()->amount);
    }

    public function test_tax_exempt_invoice_has_zero_tax(): void
    {
        $invoice = $this->makeInvoice($this->makeClient(), ['tax_rate' => 20, 'tax_exempt' => true]);

        $invoice->items()->create([
            'description' => 'Consulting', 'quantity' => 1, 'unit_price' => 500.00, 'sort_order' => 0,
        ]);

        $this->assertSame(0.0, $invoice->taxAmount());
        $this->assertSame(500.00, $invoice->total());
    }

    public function test_store_recalculates_amount_from_items_and_tax(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $client = $this->makeClient();

        $response = $this->actingAs($user)->post(route('invoices.store'), [
            'client_id' => $client->id,
            'status' => 'draft',
            'issue_date' => '2026-09-10',
            'due_date' => '',
            'amount' => '0',
            'tax_rate' => '20',
            'items' => [
                ['description' => 'Website design', 'quantity' => '1', 'unit_price' => '2500'],
                ['description' => 'Hosting setup', 'quantity' => '2', 'unit_price' => '250'],
            ],
        ]);

        $invoice = Invoice::where('client_id', $client->id)->first();

        $this->assertNotNull($invoice);
        $this->assertCount(2, $invoice->items);
        $this->assertSame(3000.00, $invoice->subtotal());
        $this->assertSame(600.00, $invoice->taxAmount());
        $this->assertEquals(3600.00, (float) $invoice->amount);
        $response->assertRedirect(route('invoices.show', $invoice));
    }

    public function test_payment_terms_net_30_sets_due_date(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $client = $this->makeClient();

        $this->actingAs($user)->post(route('invoices.store'), [
            'client_id' => $client->id,
            'status' => 'sent',
            'issue_date' => '2026-09-10',
            'due_date' => '',
            'amount' => '100',
            'payment_terms' => 'net_30',
            'items' => [
                ['description' => 'Work', 'quantity' => '1', 'unit_price' => '100'],
            ],
        ]);

        $invoice = Invoice::where('client_id', $client->id)->first();

        $this->assertNotNull($invoice);
        $this->assertSame('2026-10-10', $invoice->due_date->toDateString());
        $this->assertNotNull($invoice->sent_at);
    }

    public function test_draft_invoice_has_no_sent_at(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $client = $this->makeClient();

        $this->actingAs($user)->post(route('invoices.store'), [
            'client_id' => $client->id,
            'status' => 'draft',
            'issue_date' => '2026-09-10',
            'amount' => '100',
            'items' => [
                ['description' => 'Work', 'quantity' => '1', 'unit_price' => '100'],
            ],
        ]);

        $invoice = Invoice::where('client_id', $client->id)->first();

        $this->assertNotNull($invoice);
        $this->assertNull($invoice->sent_at);
    }

    public function test_update_replaces_line_items(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $client = $this->makeClient();
        $invoice = $this->makeInvoice($client);

        $invoice->items()->create([
            'description' => 'Old line', 'quantity' => 1, 'unit_price' => 100, 'sort_order' => 0,
        ]);

        $this->actingAs($user)->put(route('invoices.update', $invoice), [
            'client_id' => $client->id,
            'status' => 'sent',
            'issue_date' => $invoice->issue_date->toDateString(),
            'due_date' => $invoice->due_date->toDateString(),
            'amount' => '0',
            'tax_rate' => '0',
            'items' => [
                ['description' => 'New line A', 'quantity' => '1', 'unit_price' => '300'],
                ['description' => 'New line B', 'quantity' => '2', 'unit_price' => '100'],
            ],
        ]);

        $invoice = $invoice->fresh();

        $this->assertCount(2, $invoice->items);
        $this->assertEquals(500.00, (float) $invoice->amount);
        $this->assertSame(500.00, $invoice->subtotal());
    }

    public function test_pdf_shows_line_items_tax_and_bank_details(): void
    {
        $user = User::factory()->create([
            'brand_name' => 'Reda Studio',
            'tax_id' => 'ICE 002784123000067',
            'bank_details' => 'Attijariwafa Bank — RIB 007 780 0001234567890123 45',
        ]);
        $client = Client::create(['user_id' => $user->id, 'name' => 'Aisha Bennani', 'tax_id' => 'IF 40123456']);
        $invoice = $this->makeInvoice($client, ['tax_rate' => 20]);
        $invoice->items()->createMany([
            ['description' => 'Brand identity', 'quantity' => 1, 'unit_price' => 800.00, 'sort_order' => 0],
            ['description' => 'Print design', 'quantity' => 10, 'unit_price' => 20.00, 'sort_order' => 1],
        ]);
        $invoice->update(['amount' => $invoice->total()]);
        $invoice = $invoice->fresh();
        $invoice->load(['client', 'payments', 'items']);

        auth()->login($user);

        $html = view('invoices.pdf', [
            'invoice' => $invoice,
            'studio' => $user,
            'displayStatus' => $invoice->displayStatus(),
            'displayLabel' => str_replace('_', ' ', ucfirst($invoice->displayStatus())),
            'paid' => 0.0,
            'balance' => (float) $invoice->amount,
            'currency' => 'MAD',
        ])->render();

        $this->assertStringContainsString('Brand identity', $html);
        $this->assertStringContainsString('Print design', $html);
        $this->assertStringContainsString('Subtotal', $html);
        $this->assertStringContainsString('Tax (20%)', $html);
        $this->assertStringContainsString('ICE 002784123000067', $html);
        $this->assertStringContainsString('IF 40123456', $html);
        $this->assertStringContainsString('Attijariwafa Bank', $html);
        $this->assertStringContainsString('Unit Price', $html);
    }

    public function test_legacy_invoice_without_items_falls_back(): void
    {
        $invoice = $this->makeInvoice($this->makeClient(), ['description' => 'Monthly retainer']);

        $this->assertSame(1000.00, $invoice->subtotal());
        $this->assertSame(1000.00, $invoice->total());
    }
}
