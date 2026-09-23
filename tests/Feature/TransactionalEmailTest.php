<?php

namespace Tests\Feature;

use App\Mail\InvoiceCreated;
use App\Mail\InvoiceOverdueReminder;
use App\Mail\NewMessageNotification;
use App\Mail\PaymentReceived;
use App\Mail\WelcomeToPortal;
use App\Models\Client;
use App\Models\Conversation;
use App\Models\Invoice;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class TransactionalEmailTest extends TestCase
{
    use RefreshDatabase;

    private User $agency;

    private Client $client;

    private Invoice $invoice;

    protected function setUp(): void
    {
        parent::setUp();

        $this->agency = User::factory()->create([
            'name' => 'Studio Owner',
            'brand_name' => 'Stak Studio',
            'email' => 'owner@stak.test',
        ]);

        $this->client = Client::create([
            'user_id' => $this->agency->id,
            'name' => 'Acme Corp',
            'email' => 'acme@example.com',
        ]);

        $this->invoice = Invoice::create([
            'user_id' => $this->agency->id,
            'client_id' => $this->client->id,
            'number' => 'INV-20001',
            'status' => Invoice::STATUS_SENT,
            'issue_date' => today(),
            'due_date' => today()->addWeek(),
            'amount' => 1200.00,
        ]);
    }

    public function test_invoice_created_email_links_to_the_portal_invoice(): void
    {
        $html = (new InvoiceCreated($this->invoice))->render();

        $this->assertStringContainsString('INV-20001', $html);
        $this->assertStringContainsString('Acme Corp', $html);
        $this->assertStringContainsString('View &amp; Pay', $html);
        $this->assertStringContainsString(route('portal.invoices.show', $this->invoice), html_entity_decode($html));
        // The branded markdown theme is inlined into the message.
        $this->assertStringContainsString('#e85416', $html);
    }

    public function test_payment_received_email_reports_the_balance(): void
    {
        $payment = Payment::withoutGlobalScope('owner')->create([
            'user_id' => $this->agency->id,
            'invoice_id' => $this->invoice->id,
            'amount' => 200.00,
            'paid_on' => today(),
            'method' => 'stripe',
        ]);

        $forClient = (new PaymentReceived($this->invoice, $payment, forClient: true))->render();
        $this->assertStringContainsString('Payment received', $forClient);
        $this->assertStringContainsString('1,000.00', $forClient);

        $forAgency = (new PaymentReceived($this->invoice, $payment, forClient: false))->render();
        $this->assertStringContainsString('Payment recorded', $forAgency);
    }

    public function test_settled_invoice_email_says_thank_you(): void
    {
        $payment = Payment::withoutGlobalScope('owner')->create([
            'user_id' => $this->agency->id,
            'invoice_id' => $this->invoice->id,
            'amount' => 1200.00,
            'paid_on' => today(),
        ]);

        $html = (new PaymentReceived($this->invoice->fresh(), $payment, forClient: true))->render();

        $this->assertStringContainsString('settled in full', $html);
    }

    public function test_overdue_reminder_counts_the_days(): void
    {
        $this->invoice->update(['due_date' => today()->subDays(9)]);

        $html = (new InvoiceOverdueReminder($this->invoice->fresh(), 9))->render();

        $this->assertStringContainsString('9 days overdue', $html);
        $this->assertStringContainsString('Pay this invoice', $html);
    }

    public function test_welcome_email_carries_the_setup_link(): void
    {
        $url = 'http://stak.test/portal/password-setup/abc123';

        $html = (new WelcomeToPortal($this->client, $url))->render();

        $this->assertStringContainsString($url, html_entity_decode($html));
        $this->assertStringContainsString('Stak Studio', $html);
        $this->assertStringContainsString('Set your password', $html);
    }

    public function test_new_message_email_points_at_the_right_inbox(): void
    {
        $conversation = Conversation::create([
            'subject' => 'Kickoff',
            'conversationable_type' => Client::class,
            'conversationable_id' => $this->client->id,
            'last_message_at' => now(),
        ]);
        $agencyParticipant = $conversation->participants()->create(['user_id' => $this->agency->id, 'role' => 'agency']);
        $clientParticipant = $conversation->participants()->create(['client_id' => $this->client->id, 'role' => 'client']);

        $message = $conversation->messages()->create([
            'sender_type' => Client::class,
            'sender_id' => $this->client->id,
            'body' => 'Ready when you are.',
        ]);

        $toAgency = (new NewMessageNotification($agencyParticipant, $message))->render();
        $this->assertStringContainsString(route('messages.show', $conversation), html_entity_decode($toAgency));
        $this->assertStringContainsString('Ready when you are.', $toAgency);

        $toClient = (new NewMessageNotification($clientParticipant, $message))->render();
        $this->assertStringContainsString(route('portal.messages.show', $conversation), html_entity_decode($toClient));
    }

    public function test_inviting_a_client_emails_a_setup_link(): void
    {
        Mail::fake();

        $this->agency->inviteClient($this->client);

        Mail::assertSent(WelcomeToPortal::class, fn ($mail) => $mail->hasTo('acme@example.com'));

        $this->assertNotNull($this->client->fresh()->invitation_token);
    }

    public function test_the_invite_action_is_reachable_from_the_client_page(): void
    {
        Mail::fake();

        $this->actingAs($this->agency)
            ->post(route('clients.invite', $this->client))
            ->assertRedirect();

        Mail::assertSent(WelcomeToPortal::class);
    }

    public function test_creating_a_sent_invoice_emails_the_client(): void
    {
        Mail::fake();

        $this->actingAs($this->agency)
            ->post(route('invoices.store'), [
                'client_id' => $this->client->id,
                'status' => Invoice::STATUS_SENT,
                'issue_date' => today()->toDateString(),
                'amount' => 300,
                'description' => 'Design work',
            ])
            ->assertRedirect();

        Mail::assertSent(InvoiceCreated::class, fn ($mail) => $mail->hasTo('acme@example.com'));
    }

    public function test_draft_invoices_are_not_emailed(): void
    {
        Mail::fake();

        $this->actingAs($this->agency)
            ->post(route('invoices.store'), [
                'client_id' => $this->client->id,
                'status' => Invoice::STATUS_DRAFT,
                'issue_date' => today()->toDateString(),
                'amount' => 300,
                'description' => 'Design work',
            ])
            ->assertRedirect();

        Mail::assertNotSent(InvoiceCreated::class);
    }
}
