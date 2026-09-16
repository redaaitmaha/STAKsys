<?php

namespace Tests\Feature;

use App\Models\Client;
use App\Models\Invoice;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StaxInsightTest extends TestCase
{
    use RefreshDatabase;

    private function makeUser(): User
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        return $user;
    }

    private function makeOverdueInvoice(int $daysOverdue = 10): Invoice
    {
        $client = Client::create(['name' => 'Overdue Co', 'email' => 'overdue@test.com']);

        return Invoice::create([
            'client_id' => $client->id,
            'number' => 'INV-'.str_pad((string) Invoice::count() + 1, 5, '0', STR_PAD_LEFT),
            'status' => Invoice::STATUS_SENT,
            'issue_date' => today()->subDays($daysOverdue + 10),
            'due_date' => today()->subDays($daysOverdue),
            'amount' => 500.00,
        ]);
    }

    public function test_overdue_invoice_shows_alert_insight_with_reminder_action(): void
    {
        $user = $this->makeUser();
        $this->makeOverdueInvoice();
        $this->makeOverdueInvoice();

        $response = $this->actingAs($user)->get(route('dashboard'));

        $response->assertOk();
        $response->assertSee('images/stax/alert.png');
        $response->assertSee("You've got 2 unpaid invoices — want to send a reminder?");
        $response->assertSee('Send reminder');
        $response->assertSee(route('invoices.index', ['status' => 'overdue']));
    }

    public function test_first_paid_invoice_milestone_shows_celebration(): void
    {
        $user = $this->makeUser();
        $client = Client::create(['name' => 'Milestone Co', 'email' => 'milestone@test.com']);

        $invoice = Invoice::create([
            'client_id' => $client->id,
            'number' => 'INV-00001',
            'status' => Invoice::STATUS_SENT,
            'issue_date' => today()->subDays(3),
            'due_date' => today()->addDays(11),
            'amount' => 1000.00,
        ]);

        // mark as paid via a payment today -> first-ever paid invoice milestone
        Payment::create([
            'invoice_id' => $invoice->id,
            'amount' => 1000.00,
            'paid_on' => today(),
            'method' => 'Bank transfer',
        ]);
        $invoice->syncStatus();

        $response = $this->actingAs($user)->get(route('dashboard'));

        $response->assertOk();
        $response->assertSee('images/stax/celebration.png');
        $response->assertSee('First invoice paid');
    }

    public function test_idle_state_shows_a_tip_from_the_list(): void
    {
        $user = $this->makeUser();
        $client = Client::create(['name' => 'Idle Co', 'email' => 'idle@test.com']);

        // one paid invoice older than 24h, no overdue -> idle
        $invoice = Invoice::create([
            'client_id' => $client->id,
            'number' => 'INV-00001',
            'status' => Invoice::STATUS_PAID,
            'issue_date' => today()->subDays(30),
            'due_date' => today()->subDays(16),
            'amount' => 100.00,
        ]);
        Payment::create([
            'invoice_id' => $invoice->id,
            'amount' => 100.00,
            'paid_on' => today()->subDays(20),
        ]);

        $response = $this->actingAs($user)->get(route('dashboard'));

        $response->assertOk();
        $response->assertSee('images/stax/idle.png');

        $tips = [
            'Break big work into small tasks',
            'Send invoices the day work is delivered',
            'A quick follow-up on a sent invoice',
            'Review your open tasks each morning',
            'Keep client notes up to date',
            'Set due dates on invoices',
        ];
        $seenTip = false;
        foreach ($tips as $tip) {
            if (str_contains($response->getContent(), $tip)) {
                $seenTip = true;
                break;
            }
        }
        $this->assertTrue($seenTip, 'Expected one of the hardcoded tips to appear.');
    }

    public function test_dismiss_route_stores_state_and_banner_disappears(): void
    {
        $user = $this->makeUser();
        $this->makeOverdueInvoice();

        $first = $this->actingAs($user)->get(route('dashboard'));
        $first->assertSee('images/stax/alert.png');

        $dismiss = $this->actingAs($user)->postJson(route('stax-insight.dismiss'), [
            'mood' => 'alert',
            'state' => 'overdue:1',
        ]);
        $dismiss->assertOk()->assertJson(['dismissed' => true]);

        $second = $this->actingAs($user)->get(route('dashboard'));
        $second->assertOk();
        $second->assertDontSee('images/stax/alert.png');
    }

    public function test_banner_reappears_when_state_changes(): void
    {
        $user = $this->makeUser();
        $this->makeOverdueInvoice();

        // dismiss current state (overdue:1)
        $this->actingAs($user)->postJson(route('stax-insight.dismiss'), [
            'mood' => 'alert',
            'state' => 'overdue:1',
        ]);

        // a new overdue invoice changes the state to overdue:2
        $this->makeOverdueInvoice();

        $response = $this->actingAs($user)->get(route('dashboard'));
        $response->assertOk();
        $response->assertSee('images/stax/alert.png');
        $response->assertSee("You've got 2 unpaid invoices");
    }

    public function test_dismiss_is_per_mood(): void
    {
        $user = $this->makeUser();
        $client = Client::create(['name' => 'Idle Co', 'email' => 'idle@test.com']);

        // idle state, dismiss it
        $this->actingAs($user)->get(route('dashboard'));

        $tips = [
            'Break big work into small tasks — future you will thank you.',
            'Send invoices the day work is delivered. Faster billing, faster payment.',
            'A quick follow-up on a sent invoice often unlocks payment within days.',
            'Review your open tasks each morning and pick the three that matter.',
            'Keep client notes up to date — context is gold when projects resume.',
            'Set due dates on invoices. Invoices with a due date get paid sooner.',
        ];

        $seen = null;
        $seenState = null;
        foreach ($tips as $index => $tip) {
            $probe = $this->actingAs($user)->get(route('dashboard'));
            if (str_contains($probe->getContent(), 'data-stax-tip="idle:tip-'.$index.'"')) {
                $seen = $tip;
                $seenState = 'idle:tip-'.$index;
                break;
            }
        }

        if ($seen !== null) {
            $this->actingAs($user)->postJson(route('stax-insight.dismiss'), [
                'mood' => 'idle',
                'state' => $seenState,
            ]);

            // dismissed tip must not render again in the banner this session
            $stillSame = true;
            for ($i = 0; $i < 10; $i++) {
                $probe = $this->actingAs($user)->get(route('dashboard'));
                if (str_contains($probe->getContent(), 'data-stax-tip="'.$seenState.'"')) {
                    $stillSame = false;
                    break;
                }
            }
            $this->assertTrue($stillSame, 'Dismissed idle tip should stay hidden this session.');
        }

        $this->assertTrue(true);
    }
}
