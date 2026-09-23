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

class ExportCrudTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    protected function setUp(): void
    {
        parent::setUp();

        $this->user = User::factory()->create();
        $this->actingAs($this->user);
    }

    private function seedData(): array
    {
        $client = Client::create(['name' => 'Export Co', 'email' => 'export@test.com', 'company' => 'Export Inc']);
        $project = Project::create(['client_id' => $client->id, 'name' => 'Export Project', 'status' => 'active']);
        $task = Task::create(['project_id' => $project->id, 'title' => 'Export Task', 'status' => 'open', 'priority' => 'high']);
        $invoice = Invoice::create([
            'client_id' => $client->id,
            'number' => 'INV-00001',
            'status' => Invoice::STATUS_SENT,
            'issue_date' => today(),
            'due_date' => today()->addWeek(),
            'amount' => 500.00,
        ]);
        $payment = Payment::create([
            'invoice_id' => $invoice->id,
            'amount' => 200.00,
            'paid_on' => today(),
            'method' => 'wire',
        ]);

        return [$client, $project, $task, $invoice, $payment];
    }

    public function test_clients_csv_export(): void
    {
        $this->seedData();

        $response = $this->get(route('export.clients'));

        $response->assertOk();
        $this->assertStringContainsString('text/csv', (string) $response->headers->get('Content-Type'));
        $this->assertStringContainsString('clients-', $response->headers->get('Content-Disposition'));

        ob_start();
        $response->sendContent();
        $csv = ob_get_clean();

        $this->assertStringContainsString('Export Co', $csv);
        $this->assertStringContainsString('export@test.com', $csv);
        $this->assertStringContainsString('Name', $csv);
    }

    public function test_projects_csv_export(): void
    {
        $this->seedData();

        $response = $this->get(route('export.projects'));

        $response->assertOk();
        $this->assertStringContainsString('text/csv', (string) $response->headers->get('Content-Type'));

        ob_start();
        $response->sendContent();
        $csv = ob_get_clean();

        $this->assertStringContainsString('Export Project', $csv);
        $this->assertStringContainsString('Export Co', $csv);
        $this->assertStringContainsString('active', $csv);
    }

    public function test_tasks_csv_export(): void
    {
        $this->seedData();

        $response = $this->get(route('export.tasks'));

        $response->assertOk();

        ob_start();
        $response->sendContent();
        $csv = ob_get_clean();

        $this->assertStringContainsString('Export Task', $csv);
        $this->assertStringContainsString('Export Project', $csv);
        $this->assertStringContainsString('Open', $csv);
    }

    public function test_payments_csv_export(): void
    {
        $this->seedData();

        $response = $this->get(route('export.payments'));

        $response->assertOk();

        ob_start();
        $response->sendContent();
        $csv = ob_get_clean();

        $this->assertStringContainsString('INV-00001', $csv);
        $this->assertStringContainsString('200.00', $csv);
        $this->assertStringContainsString('wire', $csv);
    }

    public function test_exports_require_authentication(): void
    {
        auth()->logout();

        $this->get(route('export.clients'))->assertRedirect(route('login'));
        $this->get(route('export.projects'))->assertRedirect(route('login'));
        $this->get(route('export.tasks'))->assertRedirect(route('login'));
        $this->get(route('export.invoices'))->assertRedirect(route('login'));
        $this->get(route('export.payments'))->assertRedirect(route('login'));
    }

    public function test_empty_export_returns_headers_only(): void
    {
        $response = $this->get(route('export.clients'));

        $response->assertOk();

        ob_start();
        $response->sendContent();
        $csv = ob_get_clean();

        $lines = array_filter(explode("\n", trim($csv)));
        $this->assertCount(1, $lines);
        $this->assertStringContainsString('Name', $lines[0]);
    }
}
