<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Support\CalendarItems;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\View\View;

class CalendarController extends Controller
{
    /**
     * Deadline calendar: one visual grid for task due dates, invoice due
     * dates, and project deadlines. Month view shows dots per day; week
     * view shows full chips. Purely date-based — no time slots.
     */
    public function index(Request $request): View
    {
        $view = in_array($request->view, ['month', 'week']) ? $request->view : 'month';

        $date = $request->date ? Carbon::parse($request->date)->startOfDay() : Carbon::today();

        $search = trim((string) $request->search);
        $typeFilter = in_array($request->type, ['task', 'invoice', 'project']) ? $request->type : null;
        $overdueOnly = $request->status === 'overdue';

        // Range covering the full month grid (including leading/trailing
        // days from adjacent months) or the focused week.
        $rangeStart = $view === 'week'
            ? $date->copy()->startOfWeek(Carbon::MONDAY)
            : $date->copy()->startOfMonth()->startOfWeek(Carbon::MONDAY);
        $rangeEnd = $view === 'week'
            ? $date->copy()->endOfWeek(Carbon::SUNDAY)
            : $date->copy()->endOfMonth()->endOfWeek(Carbon::SUNDAY);

        $items = CalendarItems::forRange($rangeStart, $rangeEnd, $typeFilter)
            ->when($search, fn (Collection $all) => $all->filter(
                fn (array $item) => str_contains(mb_strtolower($item['title']), mb_strtolower($search))
                    || str_contains(mb_strtolower($item['subtitle']), mb_strtolower($search))
            ))
            ->when($overdueOnly, fn (Collection $all) => $all->where('overdue', true))
            ->values();

        $byDay = $items->groupBy('date');

        $weeks = new Collection;
        $cursor = $rangeStart->copy();
        while ($cursor->lte($rangeEnd)) {
            $week = [];
            for ($i = 0; $i < 7; $i++) {
                $week[] = [
                    'date' => $cursor->copy(),
                    'inMonth' => $view === 'week' || $cursor->isSameMonth($date),
                    'items' => $byDay->get($cursor->format('Y-m-d'), new Collection),
                ];
                $cursor->addDay();
            }
            $weeks->push($week);
        }

        return view('calendar.index', [
            'view' => $view,
            'date' => $date,
            'weeks' => $weeks,
            'overdueCount' => CalendarItems::overdueCount(),
            'items' => $items,
            'search' => $search,
            'typeFilter' => $typeFilter,
            'overdueOnly' => $overdueOnly,
            // Keep the focused day across a validation-error round trip.
            'focusedDate' => old('focused') ?: $request->focused ?: $date->format('Y-m-d'),
            'projects' => Project::orderBy('name')->get(),
        ]);
    }
}
