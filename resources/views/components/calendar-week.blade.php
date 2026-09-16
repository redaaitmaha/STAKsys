@props([
    'maxPerDay' => 4,
    'showLegend' => true,
])

@php
    use App\Support\CalendarItems;
    use Illuminate\Support\Carbon;

    $weekStart = Carbon::today()->startOfWeek(Carbon::MONDAY);
    $weekEnd = Carbon::today()->endOfWeek(Carbon::SUNDAY);

    $items = CalendarItems::forRange($weekStart, $weekEnd);
    $byDay = $items->groupBy('date');
    $overdueCount = CalendarItems::overdueCount();

    $typeColors = CalendarItems::TYPE_COLORS;
    $typeIcons = CalendarItems::TYPE_ICONS;

    $days = [];
    for ($i = 0; $i < 7; $i++) {
        $day = $weekStart->copy()->addDays($i);
        $days[] = [
            'date' => $day,
            'items' => $byDay->get($day->format('Y-m-d'), collect()),
        ];
    }
@endphp

<div class="card h-100 dash-table-card cal-widget">
    <div class="card-header d-flex align-items-center justify-content-between flex-wrap gap-2">
        <div class="d-flex align-items-center gap-2">
            <h5 class="card-title mb-0">This Week</h5>
            @if ($overdueCount > 0)
                <a href="{{ route('calendar.index', ['view' => 'week', 'status' => 'overdue']) }}"
                   class="badge rounded-pill bg-danger-subtle text-danger fw-semibold text-decoration-none">
                    {{ $overdueCount }} overdue
                </a>
            @endif
        </div>
        <div class="d-flex align-items-center gap-3">
            @if ($showLegend)
                <div class="d-none d-xl-flex align-items-center gap-3 fs-12 text-muted cal-legend-sm">
                    <span><span class="cal-dot d-inline-block me-1" style="background: var(--cal-task);"></span> Task</span>
                    <span><span class="cal-dot d-inline-block me-1" style="background: var(--cal-invoice);"></span> Invoice</span>
                    <span><span class="cal-dot d-inline-block me-1" style="background: var(--cal-project);"></span> Deadline</span>
                </div>
            @endif
            <a href="{{ route('calendar.index', ['view' => 'week']) }}" class="text-primary fs-12">View full calendar <i class="icofont-arrow-right fs-10"></i></a>
        </div>
    </div>

    <div class="card-body p-0">
        <div class="cal-scroll">
            <div class="cal-grid cal-grid-week cal-widget-grid">
                @foreach ($days as $day)
                    <div class="cal-week-col cal-widget-col {{ $day['date']->isToday() ? 'cal-today' : '' }}">
                        <div class="cal-week-head text-center py-2">
                            <div class="fs-12 text-muted text-uppercase">{{ $day['date']->format('D') }}</div>
                            <div class="fw-semibold fs-18">{{ $day['date']->day }}</div>
                        </div>
                        <div class="cal-week-items d-flex flex-column gap-2 p-2">
                            @forelse ($day['items']->take($maxPerDay) as $item)
                                <a href="{{ $item['url'] }}" class="cal-chip cal-chip-sm {{ $item['overdue'] ? 'cal-chip-overdue' : '' }}"
                                   style="--chip-color: {{ $item['overdue'] ? 'var(--cal-overdue)' : $typeColors[$item['type']] }};"
                                   title="{{ $item['title'] }} — {{ $item['subtitle'] }}">
                                    <span class="cal-chip-icon"><i class="{{ $typeIcons[$item['type']] }}"></i></span>
                                    <span class="flex-grow-1 cal-chip-text">
                                        <span class="d-block text-truncate fw-medium">{{ $item['title'] }}</span>
                                        <span class="d-block text-truncate cal-chip-sub">{{ $item['subtitle'] }}</span>
                                    </span>
                                    @if ($item['overdue'])
                                        <span class="cal-chip-flag">overdue</span>
                                    @endif
                                </a>
                            @empty
                                <div class="cal-week-empty text-muted fs-12 text-center py-2">—</div>
                            @endforelse
                            @if ($day['items']->count() > $maxPerDay)
                                <a href="{{ route('calendar.index', ['view' => 'week', 'date' => $day['date']->format('Y-m-d')]) }}"
                                   class="cal-more-link fs-12 px-2">
                                    +{{ $day['items']->count() - $maxPerDay }} more
                                </a>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
