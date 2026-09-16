<?php

namespace App\Support;

use App\Models\Invoice;
use App\Models\Project;
use App\Models\Task;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;

class CalendarItems
{
    /**
     * Chip colors per item type, shared by the calendar page and the
     * dashboard week widget. Values reference the CSS variables declared
     * in _calendar.scss.
     */
    public const TYPE_COLORS = [
        'task' => 'var(--cal-task)',
        'invoice' => 'var(--cal-invoice)',
        'project' => 'var(--cal-project)',
    ];

    public const TYPE_ICONS = [
        'task' => 'icofont-tasks',
        'invoice' => 'icofont-bill',
        'project' => 'icofont-briefcase',
    ];

    /**
     * Every calendar item in the given date range, normalized to a single
     * shape: type, title, subtitle, url, overdue flag. The type filter is
     * applied at the query level so filtered views stay cheap.
     */
    public static function forRange(Carbon $rangeStart, Carbon $rangeEnd, ?string $typeFilter = null): Collection
    {
        $items = new Collection();

        if ($typeFilter === null || $typeFilter === 'task') {
            $tasks = Task::with('project.client')
                ->whereNotNull('due_on')
                ->whereBetween('due_on', [$rangeStart, $rangeEnd])
                ->get();

            foreach ($tasks as $task) {
                $items->push([
                    'type' => 'task',
                    'id' => $task->id,
                    'date' => $task->due_on->format('Y-m-d'),
                    'title' => $task->title,
                    'subtitle' => $task->project?->client?->name ?? $task->project?->name ?? 'Task',
                    'url' => route('tasks.show', $task),
                    'overdue' => $task->due_on->isPast() && $task->status !== 'done',
                    'status' => $task->status,
                ]);
            }
        }

        if ($typeFilter === null || $typeFilter === 'invoice') {
            $invoices = Invoice::with('client')
                ->whereNotNull('due_date')
                ->whereBetween('due_date', [$rangeStart, $rangeEnd])
                ->get();

            foreach ($invoices as $invoice) {
                $items->push([
                    'type' => 'invoice',
                    'id' => $invoice->id,
                    'date' => $invoice->due_date->format('Y-m-d'),
                    'title' => $invoice->number,
                    'subtitle' => $invoice->client?->name ?? 'Invoice',
                    'url' => route('invoices.show', $invoice),
                    'overdue' => $invoice->isOverdue(),
                    'status' => $invoice->status,
                ]);
            }
        }

        if ($typeFilter === null || $typeFilter === 'project') {
            $projects = Project::with('client')
                ->whereNotNull('ends_on')
                ->whereBetween('ends_on', [$rangeStart, $rangeEnd])
                ->get();

            foreach ($projects as $project) {
                $items->push([
                    'type' => 'project',
                    'id' => $project->id,
                    'date' => $project->ends_on->format('Y-m-d'),
                    'title' => $project->name,
                    'subtitle' => 'Project deadline',
                    'url' => route('projects.show', $project),
                    'overdue' => $project->ends_on->isPast() && $project->status === 'active',
                    'status' => $project->status,
                ]);
            }
        }

        return $items->sortBy('date')->values();
    }

    /**
     * Past-due tasks + invoices, independent of any visible range.
     */
    public static function overdueCount(): int
    {
        $overdueTasks = Task::whereNotNull('due_on')
            ->where('due_on', '<', today())
            ->where('status', '!=', 'done')
            ->count();

        return $overdueTasks + Invoice::overdue()->count();
    }
}
