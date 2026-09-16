<?php

namespace Tests\Feature;

use App\Models\Client;
use App\Models\Invoice;
use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TenantIsolationTest extends TestCase
{
    use RefreshDatabase;

    private function fixtureFor(User $user): array
    {
        $this->actingAs($user);

        $client = Client::create(['name' => 'Tenant Co', 'email' => 'tenant@test.com']);
        $project = Project::create(['client_id' => $client->id, 'name' => 'Tenant project', 'status' => 'active']);
        $task = Task::create(['project_id' => $project->id, 'title' => 'Tenant task', 'status' => 'open', 'priority' => 'medium']);
        $invoice = Invoice::create([
            'client_id' => $client->id,
            'number' => 'INV-00001',
            'status' => Invoice::STATUS_SENT,
            'issue_date' => today(),
            'due_date' => today()->addWeek(),
            'amount' => 100.00,
        ]);

        return [$client, $project, $task, $invoice];
    }

    public function test_records_are_owned_by_the_authenticated_user(): void
    {
        $user = User::factory()->create();
        [$client, $project, $task, $invoice] = $this->fixtureFor($user);

        foreach ([$client, $project, $task, $invoice] as $model) {
            $this->assertSame($user->id, $model->user_id);
        }
    }

    public function test_other_user_cannot_see_records(): void
    {
        $owner = User::factory()->create();
        $this->fixtureFor($owner);

        $intruder = User::factory()->create();
        $this->actingAs($intruder);

        $this->assertSame(0, Client::count());
        $this->assertSame(0, Project::count());
        $this->assertSame(0, Task::count());
        $this->assertSame(0, Invoice::count());
    }

    public function test_other_user_cannot_open_a_foreign_record(): void
    {
        $owner = User::factory()->create();
        [, , , $invoice] = $this->fixtureFor($owner);

        $intruder = User::factory()->create();

        $this->actingAs($intruder)
            ->get(route('invoices.show', $invoice))
            ->assertNotFound();
    }

    public function test_task_creation_rejects_a_foreign_project(): void
    {
        $owner = User::factory()->create();
        [, $project] = $this->fixtureFor($owner);

        $intruder = User::factory()->create();

        $this->actingAs($intruder)
            ->post(route('tasks.store'), [
                'project_id' => $project->id,
                'title' => 'Sneaky task',
                'status' => 'open',
                'priority' => 'low',
            ])
            ->assertSessionHasErrors('project_id');
    }
}
