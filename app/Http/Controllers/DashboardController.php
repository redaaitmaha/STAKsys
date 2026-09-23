<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Conversation;
use App\Models\Invoice;
use App\Models\Payment;
use App\Models\Project;
use App\Models\Task;
use App\Support\StaxTips;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $disputedCount = Invoice::disputed()->count();
        $disputedTotal = (float) Invoice::disputed()->sum('amount');

        $stats = [
            'clients' => Client::count(),
            'active_projects' => Project::where('status', 'active')->count(),
            'open_tasks' => Task::where('status', '!=', 'done')->count(),
            'outstanding_invoices' => Invoice::outstanding()->count(),
            'outstanding_total' => (float) Invoice::outstanding()->sum('amount'),
            'revenue' => (float) Invoice::where('status', Invoice::STATUS_PAID)->sum('amount'),
            'disputed_invoices' => $disputedCount,
            'disputed_total' => $disputedTotal,
        ];

        $overdueInvoices = Invoice::with('client')
            ->overdue()
            ->orderBy('due_date')
            ->limit(5)
            ->get();

        $dueSoonInvoices = Invoice::with('client')
            ->dueSoon()
            ->orderBy('due_date')
            ->get();

        $revenueTrend = $this->revenueTrend();

        $staxInsight = $this->staxInsight($stats);

        // "What needs my attention today": items with a deadline or waiting
        // on the user, surfaced above the fold on the dashboard.
        $dueSoonTasks = Task::with('project')
            ->where('status', '!=', 'done')
            ->whereNotNull('due_on')
            ->whereBetween('due_on', [today(), today()->addDays(7)])
            ->orderBy('due_on')
            ->limit(5)
            ->get();

        $unreadMessages = Conversation::unreadTotalFor(auth()->user());

        return view('dashboard', compact(
            'stats', 'overdueInvoices', 'dueSoonInvoices', 'revenueTrend', 'staxInsight',
            'dueSoonTasks', 'unreadMessages'
        ));
    }

    /**
     * Data-driven Stax Insight banner state (priority: overdue > milestone > idle tip).
     * Returns null when the current state was dismissed this session; a changed
     * state (different overdue count, different milestone, new tip) reappears.
     */
    private function staxInsight(array $stats): ?array
    {
        $overdueCount = Invoice::overdue()->count();

        if ($overdueCount > 0) {
            $insight = [
                'mood' => 'alert',
                'message' => "You've got {$overdueCount} unpaid ".Str::plural('invoice', $overdueCount).' — want to send a reminder?',
                'action_label' => 'Send reminder',
                'action_url' => route('invoices.index', ['status' => 'overdue']),
                'state' => "overdue:{$overdueCount}",
            ];
        } elseif ($milestone = $this->freshMilestone()) {
            $insight = [
                'mood' => 'celebration',
                'message' => $milestone,
                'action_label' => null,
                'action_url' => null,
                'state' => 'milestone:'.md5($milestone),
            ];
        } else {
            $tip = StaxTips::random();
            $tipIndex = StaxTips::indexOf($tip);

            $insight = [
                'mood' => 'idle',
                'message' => $tip,
                'action_label' => null,
                'action_url' => null,
                'state' => 'idle:tip-'.$tipIndex,
            ];
        }

        if (session('stax_dismissed_'.$insight['mood']) === $insight['state']) {
            return null;
        }

        return $insight;
    }

    /**
     * A milestone that just happened: the first invoice ever was paid within
     * the last 24 hours, or the client count just hit 5 (client #5 created
     * within the last 24 hours). Null when neither is fresh.
     */
    private function freshMilestone(): ?string
    {
        $paidInvoiceCount = Invoice::where('status', Invoice::STATUS_PAID)->count();

        $paidRecently = Payment::where('paid_on', '>=', Carbon::now()->subDay())->exists();

        if ($paidInvoiceCount === 1 && $paidRecently) {
            return 'First invoice paid — congratulations! Your business is officially rolling.';
        }

        $clientCount = Client::count();

        if ($clientCount === 5 && Client::where('created_at', '>=', Carbon::now()->subDay())->exists()) {
            return 'Five clients! Your roster is growing — nice work.';
        }

        return null;
    }

    /**
     * Daily payment totals for the last 7 days (including today).
     */
    private function revenueTrend(): array
    {
        $start = Carbon::today()->subDays(6);

        $daily = Payment::query()
            ->where('paid_on', '>=', $start)
            ->get(['paid_on', 'amount'])
            ->groupBy(fn (Payment $p) => $p->paid_on->format('Y-m-d'))
            ->map(fn ($group) => (float) $group->sum('amount'));

        $trend = [];
        for ($i = 0; $i < 7; $i++) {
            $date = Carbon::today()->subDays(6 - $i)->format('Y-m-d');
            $trend[] = $daily->get($date, 0.0);
        }

        return $trend;
    }
}
