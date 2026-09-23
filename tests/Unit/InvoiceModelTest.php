<?php

namespace Tests\Unit;

use App\Models\Client;
use App\Models\Invoice;
use App\Models\InvoiceItem;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class InvoiceModelTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    private Client $client;

    protected function setUp(): void
    {
        parent::setUp();

        $this->user = User::factory()->create();
        $this->actingAs($this->user);
        $this->client = Client::create(['name' => 'Test Co']);
    }

    private function makeInvoice(array $attrs = []): Invoice
    {
        return Invoice::create(array_merge([
            'client_id' => $this->client->id,
            'number' => 'INV-'.str_pad((string) (Invoice::withoutGlobalScopes()->max('id') + 1), 5, '0', STR_PAD_LEFT),
            'status' => Invoice::STATUS_SENT,
            'issue_date' => today(),
            'due_date' => today()->addDays(14),
            'amount' => 1000.00,
        ], $attrs));
    }

    public function test_subtotal_with_items(): void
    {
        $invoice = $this->makeInvoice();
        $invoice->items()->createMany([
            ['description' => 'A', 'quantity' => 2, 'unit_price' => 300, 'sort_order' => 0],
            ['description' => 'B', 'quantity' => 1, 'unit_price' => 400, 'sort_order' => 1],
        ]);

        $this->assertSame(1000.00, $invoice->subtotal());
    }

    public function test_subtotal_without_items_falls_back_to_amount(): void
    {
        $invoice = $this->makeInvoice(['amount' => 750.00]);

        $this->assertSame(750.00, $invoice->subtotal());
    }

    public function test_discount_amount_capped_at_subtotal(): void
    {
        $invoice = $this->makeInvoice(['amount' => 100.00, 'discount' => 150.00]);

        $this->assertSame(100.00, $invoice->discountAmount());
    }

    public function test_tax_amount_calculation(): void
    {
        $invoice = $this->makeInvoice(['amount' => 1000.00, 'tax_rate' => 20, 'discount' => 200]);

        $this->assertSame(160.00, $invoice->taxAmount());
    }

    public function test_tax_exempt_returns_zero_tax(): void
    {
        $invoice = $this->makeInvoice(['amount' => 1000.00, 'tax_rate' => 20, 'tax_exempt' => true]);

        $this->assertSame(0.0, $invoice->taxAmount());
    }

    public function test_total_calculation(): void
    {
        $invoice = $this->makeInvoice(['amount' => 1000.00, 'discount' => 100, 'tax_rate' => 10]);

        $this->assertSame(990.00, $invoice->total());
    }

    public function test_paid_amount_sums_payments(): void
    {
        $invoice = $this->makeInvoice();
        Payment::create(['invoice_id' => $invoice->id, 'amount' => 300, 'paid_on' => today()]);
        Payment::create(['invoice_id' => $invoice->id, 'amount' => 200, 'paid_on' => today()]);

        $this->assertSame(500.00, $invoice->paidAmount());
    }

    public function test_balance_is_amount_minus_paid(): void
    {
        $invoice = $this->makeInvoice(['amount' => 1000.00]);
        Payment::create(['invoice_id' => $invoice->id, 'amount' => 400, 'paid_on' => today()]);

        $this->assertSame(600.00, $invoice->balance());
    }

    public function test_is_overdue_true_for_past_due_unsettled(): void
    {
        $invoice = $this->makeInvoice(['due_date' => today()->subDay(), 'status' => Invoice::STATUS_SENT]);

        $this->assertTrue($invoice->isOverdue());
    }

    public function test_is_overdue_false_for_paid(): void
    {
        $invoice = $this->makeInvoice(['due_date' => today()->subDay(), 'status' => Invoice::STATUS_PAID]);

        $this->assertFalse($invoice->isOverdue());
    }

    public function test_is_overdue_false_for_future_due(): void
    {
        $invoice = $this->makeInvoice(['due_date' => today()->addWeek()]);

        $this->assertFalse($invoice->isOverdue());
    }

    public function test_display_status_returns_overdue_when_applicable(): void
    {
        $invoice = $this->makeInvoice(['due_date' => today()->subDay(), 'status' => Invoice::STATUS_SENT]);

        $this->assertSame('overdue', $invoice->displayStatus());
    }

    public function test_display_status_returns_stored_status_when_not_overdue(): void
    {
        $invoice = $this->makeInvoice(['status' => Invoice::STATUS_DRAFT]);

        $this->assertSame('draft', $invoice->displayStatus());
    }

    public function test_outstanding_scope_excludes_paid_and_written_off(): void
    {
        $sent = $this->makeInvoice(['status' => Invoice::STATUS_SENT]);
        $paid = $this->makeInvoice(['status' => Invoice::STATUS_PAID]);
        $writtenOff = $this->makeInvoice(['status' => Invoice::STATUS_WRITTEN_OFF]);

        $ids = Invoice::outstanding()->pluck('id')->toArray();

        $this->assertContains($sent->id, $ids);
        $this->assertNotContains($paid->id, $ids);
        $this->assertNotContains($writtenOff->id, $ids);
    }

    public function test_disputed_scope(): void
    {
        $disputed = $this->makeInvoice(['status' => Invoice::STATUS_DISPUTED]);
        $sent = $this->makeInvoice(['status' => Invoice::STATUS_SENT]);

        $ids = Invoice::disputed()->pluck('id')->toArray();

        $this->assertContains($disputed->id, $ids);
        $this->assertNotContains($sent->id, $ids);
    }

    public function test_invoice_item_total(): void
    {
        $item = new InvoiceItem(['quantity' => 3, 'unit_price' => 150.50]);

        $this->assertSame(451.50, $item->total());
    }

    public function test_recalculate_updates_amount(): void
    {
        $invoice = $this->makeInvoice(['amount' => 0, 'tax_rate' => 0]);
        $invoice->items()->create([
            'description' => 'Work', 'quantity' => 5, 'unit_price' => 200, 'sort_order' => 0,
        ]);

        $invoice->recalculate();

        $this->assertEquals(1000.00, (float) $invoice->fresh()->amount);
    }

    public function test_currency_code_attribute_uses_invoice_currency(): void
    {
        $invoice = $this->makeInvoice(['currency' => 'eur']);

        $this->assertSame('EUR', $invoice->currency_code);
    }

    public function test_currency_code_attribute_falls_back_to_user(): void
    {
        $this->user->update(['currency' => 'GBP']);
        $invoice = $this->makeInvoice(['currency' => null]);

        $this->assertSame('GBP', $invoice->currency_code);
    }
}
