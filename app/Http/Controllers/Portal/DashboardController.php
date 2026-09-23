<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Models\Conversation;
use App\Models\Invoice;
use App\Models\Project;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $client = Auth::guard('client')->user();

        $invoices = Invoice::query()
            ->forClient($client)
            ->withCount('payments')
            ->orderByDesc('issue_date')
            ->get();

        $projects = Project::query()
            ->forClient($client)
            ->orderByDesc('starts_on')
            ->get();

        $outstanding = $invoices
            ->filter(fn (Invoice $invoice) => $invoice->status !== Invoice::STATUS_PAID && $invoice->status !== Invoice::STATUS_WRITTEN_OFF)
            ->sum(fn (Invoice $invoice) => $invoice->balance());

        return view('portal.dashboard', [
            'client' => $client,
            'invoices' => $invoices,
            'projects' => $projects,
            'outstandingTotal' => round((float) $outstanding, 2),
            'unreadMessages' => Conversation::unreadTotalFor(null, $client),
        ]);
    }
}
