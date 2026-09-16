<?php

namespace Tests\Feature;

use App\Models\Client;
use App\Models\Invoice;
use App\Models\Payment;
use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UndoDeleteTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    protected function setUp(): void
    {
        parent::setUp();

        $this->user = User::factory()->create();
        $this->actingAs($this->user);
    }

    private function makeTask(): Task
    {
        $client = Client::create(['name' => 'Acme']);
        $project = Project::create(['client_id' => $client->id, 'name' => 'Project A', 'status' => 'active']);

        return Task::create(['project_id' => $project->id, 'title' => 'Task A', 'status' => 'open', 'priority' => 'medium']);
    }

    private function makePayment(): array
    {
        $client = Client::create(['name' => 'Acme']);
        $invoice = Invoice::create([
            'client_id' => $client->id,
            'number' => 'INV-00001',
            'status' => Invoice::STATUS_SENT,
            'issue_date' => today()->subMonth(),
            'due_date' => today()->addWeek(),
            'amount' => 100.00,
        ]);
        $payment = Payment::create(['invoice_id' => $invoice->id, 'amount' => 40.00, 'paid_on' => today()]);

        return [$invoice, $payment];
    }

    public function test_task_delete_soft_deletes_and_can_be_restored(): void
    {
        $task = $this->makeTask();

        $this->actingAs($this->user)
            ->delete(route('tasks.destroy', $task))
            ->assertRedirect();

        $this->assertSoftDeleted('tasks', ['id' => $task->id]);
        $this->assertNull(Task::find($task->id));

        $this->actingAs($this->user)
            ->post(route('tasks.restore', $task))
            ->assertRedirect();

        $this->assertDatabaseHas('tasks', ['id' => $task->id, 'deleted_at' => null]);
        $this->assertNotNull(Task::find($task->id));
    }

    public function test_payment_delete_soft_deletes_and_can_be_restored(): void
    {
        [$invoice, $payment] = $this->makePayment();
        $invoice->syncStatus();
        $this->assertSame(Invoice::STATUS_PARTIAL, $invoice->fresh()->status);

        $this->actingAs($this->user)
            ->delete(route('payments.destroy', $payment))
            ->assertRedirect();

        $this->assertSoftDeleted('payments', ['id' => $payment->id]);
        $this->assertSame(Invoice::STATUS_SENT, $invoice->fresh()->status);

        $this->actingAs($this->user)
            ->post(route('payments.restore', $payment))
            ->assertRedirect();

        $this->assertDatabaseHas('payments', ['id' => $payment->id, 'deleted_at' => null]);
        $this->assertSame(Invoice::STATUS_PARTIAL, $invoice->fresh()->status);
    }

    public function test_task_delete_flashes_undo_action_in_toast(): void
    {
        $task = $this->makeTask();

        $response = $this->actingAs($this->user)
            ->delete(route('tasks.destroy', $task));

        $response->assertSessionHas('toast', function (array $toast) {
            return isset($toast['action']['label'], $toast['action']['url'])
                && $toast['action']['label'] === 'Undo'
                && $toast['duration'] === 5000;
        });
    }

    public function test_payment_delete_flashes_undo_action_in_toast(): void
    {
        [, $payment] = $this->makePayment();

        $response = $this->actingAs($this->user)
            ->delete(route('payments.destroy', $payment));

        $response->assertSessionHas('toast', function (array $toast) {
            return isset($toast['action']['label'], $toast['action']['url'])
                && $toast['action']['label'] === 'Undo'
                && $toast['duration'] === 5000;
        });
    }
}
