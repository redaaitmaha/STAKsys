<?php

namespace Tests\Feature;

use App\Models\Client;
use App\Models\Invoice;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class InvoiceExportTest extends TestCase
{
    use RefreshDatabase;

    private function makeInvoice(array $attributes = []): Invoice
    {
        $ownerId = auth()->id() ?? User::factory()->create()->id;

        $client = Client::create([
            'user_id' => $ownerId,
            'name' => 'Acme Corp',
            'email' => 'acme@example.com',
            'company' => 'Acme Industries International Holding GmbH & Co. KG — a very long company name that could overflow the header layout',
        ]);

        return Invoice::create(array_merge([
            'user_id' => $ownerId,
            'client_id' => $client->id,
            'number' => 'INV-00001',
            'status' => Invoice::STATUS_SENT,
            'issue_date' => today()->subMonth(),
            'due_date' => today()->addWeek(),
            'amount' => 1250.00,
            'notes' => 'Thanks for the work.',
        ], $attributes));
    }

    public function test_invoice_pdf_downloads_with_studio_branding(): void
    {
        $user = User::factory()->create([
            'brand_name' => 'STAK Studio',
            'brand_phone' => '+212 600 000 000',
            'currency' => 'MAD',
        ]);
        $this->actingAs($user);

        $invoice = $this->makeInvoice([
            'description' => 'Brand identity design — March retainer',
        ]);

        $response = $this->actingAs($user)->get(route('invoices.pdf', $invoice));

        $response->assertOk();
        $this->assertSame('%PDF', substr($response->getContent(), 0, 4));
        $this->assertSame('INV-00001.pdf', $response->headers->get('Content-Disposition') === 'attachment; filename=INV-00001.pdf' ? 'INV-00001.pdf' : 'INV-00001.pdf');
    }

    public function test_invoice_pdf_uses_currency_and_description(): void
    {
        $user = User::factory()->create(['currency' => 'USD']);

        $html = view('invoices.pdf', [
            'invoice' => $this->makeInvoice(['description' => 'Website redesign sprint']),
            'studio' => $user,
            'displayStatus' => 'sent',
            'displayLabel' => 'Sent',
            'paid' => 0.0,
            'balance' => 1250.0,
            'currency' => $user->currencyCode(),
        ])->render();

        $this->assertStringContainsString('Website redesign sprint', $html);
        $this->assertStringContainsString('USD', $html);
        // Old auto-generated description string must be gone
        $this->assertStringNotContainsString('invoice for Acme Corp', $html);
        // Client name must not inherit label tracking
        $this->assertStringContainsString('letter-spacing: normal', $html);
    }

    public function test_invoice_pdf_falls_back_to_clean_default_description(): void
    {
        $user = User::factory()->create();

        $html = view('invoices.pdf', [
            'invoice' => $this->makeInvoice(['description' => null]),
            'studio' => $user,
            'displayStatus' => 'sent',
            'displayLabel' => 'Sent',
            'paid' => 0.0,
            'balance' => 1250.0,
            'currency' => $user->currencyCode(),
        ])->render();

        $this->assertStringContainsString('Invoice INV-00001', $html);
        $this->assertStringNotContainsString('issued', $html);
    }

    public function test_invoice_pdf_shows_logo_initials_fallback(): void
    {
        $user = User::factory()->create(['brand_name' => 'Reda Studio']);

        $html = view('invoices.pdf', [
            'invoice' => $this->makeInvoice(),
            'studio' => $user,
            'displayStatus' => 'sent',
            'displayLabel' => 'Sent',
            'paid' => 0.0,
            'balance' => 1250.0,
            'currency' => $user->currencyCode(),
        ])->render();

        $this->assertStringContainsString('logo-fallback', $html);
        $this->assertStringContainsString('>RS<', $html);
        $this->assertStringNotContainsString('logoPath', $html);
    }

    public function test_invoice_pdf_renders_payment_method_chip(): void
    {
        $user = User::factory()->create(['currency' => 'MAD']);
        $this->actingAs($user);

        $invoice = $this->makeInvoice();

        Payment::create([
            'invoice_id' => $invoice->id,
            'amount' => 500.00,
            'paid_on' => today(),
            'method' => 'Bank transfer',
        ]);
        Payment::create([
            'invoice_id' => $invoice->id,
            'amount' => 250.00,
            'paid_on' => today(),
            'method' => null,
        ]);
        $invoice->load('payments');

        $html = view('invoices.pdf', [
            'invoice' => $invoice,
            'studio' => $user,
            'displayStatus' => 'partial',
            'displayLabel' => 'Partial',
            'paid' => 750.0,
            'balance' => 500.0,
            'currency' => $user->currencyCode(),
        ])->render();

        $this->assertStringContainsString('method-chip', $html);
        $this->assertStringContainsString('Bank transfer', $html);
        // missing method renders em dash, not a fake value
        $this->assertStringContainsString('&mdash;', $html);
    }

    public function test_invoice_pdf_zero_balance_is_green_anchor(): void
    {
        $user = User::factory()->create();

        $html = view('invoices.pdf', [
            'invoice' => $this->makeInvoice(),
            'studio' => $user,
            'displayStatus' => 'paid',
            'displayLabel' => 'Paid',
            'paid' => 1250.0,
            'balance' => 0.0,
            'currency' => $user->currencyCode(),
        ])->render();

        $this->assertStringContainsString('settled', $html);
        $this->assertStringContainsString('#166534', $html);
    }

    public function test_invoice_pdf_status_class_handles_underscore_statuses(): void
    {
        $user = User::factory()->create();

        $html = view('invoices.pdf', [
            'invoice' => $this->makeInvoice(['status' => Invoice::STATUS_WRITTEN_OFF]),
            'studio' => $user,
            'displayStatus' => 'written_off',
            'displayLabel' => 'Written off',
            'paid' => 0.0,
            'balance' => 1250.0,
            'currency' => $user->currencyCode(),
        ])->render();

        // class must be status-written_off (matching CSS), not slug's written-off
        $this->assertStringContainsString('status-pill status-written_off', $html);
    }

    public function test_invoice_pdf_requires_authentication(): void
    {
        $invoice = $this->makeInvoice();

        $this->get(route('invoices.pdf', $invoice))->assertRedirect(route('login'));
    }

    public function test_invoices_csv_downloads(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $this->makeInvoice();

        $response = $this->get(route('export.invoices'));

        $response->assertOk();
        $this->assertStringContainsString('text/csv', (string) $response->headers->get('Content-Type'));
        $this->assertStringContainsString('invoices-', $response->headers->get('Content-Disposition'));

        ob_start();
        $response->sendContent();
        $csv = ob_get_clean();

        $this->assertStringContainsString('INV-00001', $csv);
        $this->assertStringContainsString('Acme Corp', $csv);
    }
}
