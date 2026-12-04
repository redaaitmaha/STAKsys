<?php

namespace Tests\Feature;

use App\Models\Invoice;
use App\Models\User;
use Database\Seeders\DemoAgencySeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DemoAgencySeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_rerunning_the_demo_preserves_the_agency_and_its_invoices(): void
    {
        $this->seed(DemoAgencySeeder::class);
        $agency = User::where('email', 'studio@atlas-frame.test')->sole();
        $invoice = Invoice::where('user_id', $agency->id)->firstOrFail();
        $invoice->update(['notes' => 'Reviewed by the account manager']);
        $count = Invoice::where('user_id', $agency->id)->count();

        $this->seed(DemoAgencySeeder::class);

        $this->assertGreaterThan(0, $agency->clients()->count());
        $this->assertSame($count, Invoice::where('user_id', $agency->id)->count());
        $this->assertSame('Reviewed by the account manager', $invoice->fresh()->notes);
    }
}
