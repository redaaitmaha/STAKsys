<?php

namespace Database\Seeders;

use App\Models\Client;
use App\Models\Conversation;
use App\Models\ConversationParticipant;
use App\Models\Invoice;
use App\Models\Project;
use App\Models\StaxNotification;
use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use RuntimeException;

class DemoAgencySeeder extends Seeder
{
    private const EMAIL = 'studio@atlas-frame.test';

    private const PASSWORD = 'AtlasDemo2026!';

    public function run(): void
    {
        if (! app()->environment('local', 'testing')) {
            throw new RuntimeException('The demo agency can only be seeded in a local or testing environment.');
        }

        $created = DB::transaction(function (): bool {
            $now = CarbonImmutable::now()->startOfSecond();
            $agency = User::firstOrCreate(['email' => self::EMAIL], [
                'name' => 'Nadia Benali',
                'email_verified_at' => $now->subMonths(6),
                'password' => self::PASSWORD,
                'brand_name' => 'Atlas Frame Studio',
                'brand_address' => 'Quartier Gauthier, Casablanca, Morocco',
                'currency' => 'MAD',
            ]);

            if (! $agency->wasRecentlyCreated) {
                return false;
            }

            foreach (DemoAgencyData::CLIENTS as $index => $data) {
                $client = $this->seedClient($agency, $data, $now);
                $project = $this->seedProject($client, $data, $now);
                $this->seedInvoices($client, $project, $data, $index, $now);

                if ($data['conversation'] !== null) {
                    $this->seedConversation($agency, $client, $project, $data['conversation'], $index, $now);
                }
            }

            $dueSoon = Invoice::where('user_id', $agency->id)->dueSoon()->count();
            StaxNotification::create([
                'user_id' => $agency->id,
                'key' => 'due_soon:'.$dueSoon,
                'read_at' => $now->subHours(2),
            ]);

            return true;
        }, 3);

        $this->command?->info($created
            ? 'Atlas Frame Studio was created. Agency sign-in: '.self::EMAIL
            : 'Atlas Frame Studio already exists. Existing records were kept.');
    }

    private function seedClient(User $agency, array $data, CarbonImmutable $now): Client
    {
        $hasPortal = $data['conversation'] !== null;
        $client = $agency->clients()->create([
            'name' => $data['contact'],
            'company' => $data['company'],
            'email' => $data['email'],
            'address' => $data['district'],
            'city' => $data['city'],
            'notes' => $data['brief'],
            'password' => $hasPortal ? self::PASSWORD : null,
            'email_verified_at' => $hasPortal ? $now->subMonths(3) : null,
            'created_at' => $now->subMonths(4),
        ]);

        if ($data['invite_pending'] ?? false) {
            $client->forceFill(['invitation_token' => Str::random(64)])->save();
        }

        return $client;
    }

    private function seedProject(Client $client, array $data, CarbonImmutable $now): Project
    {
        $today = $now->startOfDay();
        [$title, $status, $budget, $daysSinceStart, $daysUntilEnd] = $data['project'];
        $startsOn = $today->subDays($daysSinceStart);
        $project = $client->projects()->create([
            'user_id' => $client->user_id,
            'name' => $title,
            'description' => $data['brief'],
            'status' => $status,
            'budget' => $budget,
            'starts_on' => $startsOn,
            'ends_on' => $today->addDays($daysUntilEnd),
            'created_at' => $startsOn,
        ]);

        foreach ($data['tasks'] as [$taskTitle, $description, $taskStatus, $priority, $daysUntilDue]) {
            $project->tasks()->create([
                'user_id' => $client->user_id,
                'title' => $taskTitle,
                'description' => $description,
                'status' => $taskStatus,
                'priority' => $priority,
                'due_on' => $today->addDays($daysUntilDue),
                'created_at' => $startsOn,
            ]);
        }

        return $project;
    }

    private function seedInvoices(Client $client, Project $project, array $data, int $index, CarbonImmutable $now): void
    {
        $today = $now->startOfDay();
        $paidOn = $today->subDays($data['deposit_paid_days_ago']);
        $deposit = $this->createInvoice($client, [
            'number' => sprintf('INV-%05d', $index * 2 + 1),
            'description' => $project->name.' / kickoff and discovery',
            'status' => Invoice::STATUS_SENT,
            'issue_date' => $paidOn->subDays(12),
            'due_date' => $paidOn->addDays(3),
            'tax_rate' => 20,
        ], $data['deposit_items']);
        $this->recordPayment($deposit, (float) $deposit->amount, $paidOn, 'Bank transfer', 'Kickoff invoice settled.');
        $deposit->syncStatus();

        [$status, $daysUntilDue] = $data['balance'];
        $dueDate = $today->addDays($daysUntilDue);
        $invoice = $this->createInvoice($client, [
            'number' => sprintf('INV-%05d', $index * 2 + 2),
            'description' => $project->name.' / production and delivery',
            'status' => in_array($status, [Invoice::STATUS_PAID, Invoice::STATUS_PARTIAL], true)
                ? Invoice::STATUS_SENT
                : $status,
            'issue_date' => $dueDate->subDays(30),
            'due_date' => $dueDate,
            'discount' => $data['discount'] ?? 0,
            'tax_rate' => 20,
            'tax_exempt' => $data['tax_exempt'] ?? false,
            'notes' => $data['invoice_note'] ?? null,
        ], $data['balance_items']);

        if ($status === Invoice::STATUS_PAID || $status === Invoice::STATUS_PARTIAL) {
            $paidOn = $data['balance_paid_days_ago'];
            $amount = (float) $invoice->amount;
            $firstPayment = round($amount * 0.4, 2);
            $this->recordPayment($invoice, $firstPayment, $today->subDays($paidOn + 2), 'Bank transfer', 'Production installment received.');

            if ($status === Invoice::STATUS_PAID) {
                $this->recordPayment($invoice, round($amount - $firstPayment, 2), $today->subDays($paidOn), 'Bank transfer', 'Final installment received.');
            }

            $invoice->syncStatus();
        }
    }

    private function createInvoice(Client $client, array $attributes, array $items): Invoice
    {
        $issueDate = $attributes['issue_date'];
        $isDraft = $attributes['status'] === Invoice::STATUS_DRAFT;
        $invoice = $client->invoices()->create($attributes + [
            'user_id' => $client->user_id,
            'currency' => 'MAD',
            'payment_method' => 'bank',
            'payment_terms' => 'Please include the invoice number with your bank transfer.',
            'sent_at' => $isDraft ? null : $issueDate->setTime(10, 0),
            'created_at' => $issueDate,
        ]);

        foreach ($items as $index => [$description, $quantity, $unitPrice]) {
            $invoice->items()->create([
                'description' => $description,
                'quantity' => $quantity,
                'unit_price' => $unitPrice,
                'sort_order' => $index,
            ]);
        }

        $invoice->recalculate();

        return $invoice;
    }

    private function recordPayment(Invoice $invoice, float $amount, CarbonImmutable $paidOn, string $method, string $notes): void
    {
        $invoice->payments()->create([
            'user_id' => $invoice->user_id,
            'amount' => $amount,
            'paid_on' => $paidOn,
            'method' => $method,
            'notes' => $notes,
            'created_at' => $paidOn,
        ]);
    }

    private function seedConversation(User $agency, Client $client, Project $project, array $data, int $index, CarbonImmutable $now): void
    {
        [$subject, $opening, $answer, $followUp] = $data;
        $lastMessageAt = $now->subHours(2 + $index * 14);
        $firstMessageAt = $lastMessageAt->subDays(2);
        $answerAt = $lastMessageAt->subHours(4);
        $topic = $index % 2 === 0 ? $project : $client;
        $conversation = Conversation::create([
            'subject' => $subject,
            'conversationable_type' => $topic->getMorphClass(),
            'conversationable_id' => $topic->id,
            'last_message_at' => $lastMessageAt,
            'created_at' => $firstMessageAt,
        ]);

        $conversation->participants()->createMany([
            ['user_id' => $agency->id, 'role' => ConversationParticipant::ROLE_AGENCY, 'read_at' => $index % 2 === 0 ? $firstMessageAt : $lastMessageAt],
            ['client_id' => $client->id, 'role' => ConversationParticipant::ROLE_CLIENT, 'read_at' => $answerAt],
        ]);

        foreach ([[$agency, $opening, $firstMessageAt], [$client, $answer, $answerAt], [$agency, $followUp, $lastMessageAt]] as [$sender, $body, $sentAt]) {
            $conversation->messages()->create([
                'sender_type' => $sender->getMorphClass(),
                'sender_id' => $sender->id,
                'body' => $body,
                'created_at' => $sentAt,
                'updated_at' => $sentAt,
            ]);
        }
    }
}
