<?php

namespace Tests\Feature;

use App\Models\Client;
use App\Models\Invoice;
use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class OwnershipContractTest extends TestCase
{
    use RefreshDatabase;

    public function test_model_creation_always_stamps_the_authenticated_owner(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $client = Client::create(['name' => 'Acme']);

        $this->assertSame($user->id, $client->user_id);
    }

    public function test_explicit_null_user_id_is_replaced_by_the_authenticated_owner(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $client = Client::create(['user_id' => null, 'name' => 'Acme']);

        $this->assertSame($user->id, $client->user_id);
    }

    public function test_domain_tables_reject_a_null_user_id(): void
    {
        $this->expectException(QueryException::class);

        DB::table('clients')->insert([
            'user_id' => null,
            'name' => 'Orphan Co',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public function test_user_deletion_cascades_to_owned_records(): void
    {
        if (DB::connection()->getDriverName() === 'sqlite') {
            $this->markTestSkipped(
                'Cascade FKs are only created on MySQL; the hardening migration skips SQLite.'
            );
        }

        $user = User::factory()->create();
        $this->actingAs($user);

        $client = Client::create(['name' => 'Acme']);
        $project = Project::create(['client_id' => $client->id, 'name' => 'P', 'status' => 'active']);
        Task::create(['project_id' => $project->id, 'title' => 'T', 'status' => 'open', 'priority' => 'low']);
        Invoice::create([
            'client_id' => $client->id,
            'number' => 'INV-00001',
            'status' => Invoice::STATUS_SENT,
            'issue_date' => today(),
            'due_date' => today()->addWeek(),
            'amount' => 100.00,
        ]);

        $clientId = $client->id;

        $user->delete();

        $this->assertDatabaseMissing('clients', ['id' => $clientId]);
        $this->assertSame(0, DB::table('projects')->count());
        $this->assertSame(0, DB::table('tasks')->count());
        $this->assertSame(0, DB::table('invoices')->count());
    }
}
