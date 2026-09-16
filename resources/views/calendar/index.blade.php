<x-app-layout>
    @section('title', 'Calendar')

    @php
        $typeColors = \App\Support\CalendarItems::TYPE_COLORS;
        $typeIcons = \App\Support\CalendarItems::TYPE_ICONS;
        $dayNames = ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'];

        $rangeTitle = $view === 'week'
            ? $date->copy()->startOfWeek(\Illuminate\Support\Carbon::MONDAY)->format('M j').' – '.$date->copy()->endOfWeek(\Illuminate\Support\Carbon::SUNDAY)->format('M j, Y')
            : $date->format('F Y');

        $navBack = $view === 'week' ? 'subWeek' : 'subMonth';
        $navForward = $view === 'week' ? 'addWeek' : 'addMonth';

        $baseQuery = array_filter([
            'view' => $view,
            'date' => $date->format('Y-m-d'),
            'search' => $search,
            'type' => $typeFilter,
            'status' => $overdueOnly ? 'overdue' : null,
        ], fn ($value) => $value !== null && $value !== '');

        $calUrl = function (array $overrides = []) use ($baseQuery) {
            $params = array_merge($baseQuery, $overrides);

            return route('calendar.index', array_filter($params, fn ($value) => $value !== null && $value !== ''));
        };

        // Day items as JSON for the month-view day panel.
        $dayItemsJson = [];
        foreach ($weeks as $week) {
            foreach ($week as $day) {
                $dayItemsJson[$day['date']->format('Y-m-d')] = $day['items']->map(fn ($item) => [
                    'type' => $item['type'],
                    'title' => $item['title'],
                    'subtitle' => $item['subtitle'],
                    'url' => $item['url'],
                    'overdue' => $item['overdue'],
                    'color' => $item['overdue'] ? 'var(--cal-overdue)' : $typeColors[$item['type']],
                    'icon' => $typeIcons[$item['type']],
                ])->values()->all();
            }
        }
    @endphp

    <x-slot name="header">
        <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
            <div class="d-flex align-items-center gap-3 flex-wrap">
                <div>
                    <h4 class="mb-0 fw-semibold">Calendar</h4>
                    <p class="text-muted mb-0">Deadlines and due dates in one view.</p>
                </div>
                @if ($overdueCount > 0)
                    <a href="{{ $calUrl(['status' => 'overdue']) }}" class="badge rounded-pill bg-danger-subtle text-danger fw-semibold text-decoration-none">
                        <i class="icofont-exclamation-circle me-1"></i>{{ $overdueCount }} overdue
                    </a>
                @endif
            </div>

            <div class="d-flex gap-2 align-items-center flex-wrap">
                <div class="btn-group" role="group" aria-label="Calendar view">
                    <a href="{{ $calUrl(['view' => 'month']) }}" class="btn btn-sm {{ $view === 'month' ? 'btn-primary' : 'btn-light border' }}">
                        <i class="icofont-ui-calendar me-1"></i>Month
                    </a>
                    <a href="{{ $calUrl(['view' => 'week']) }}" class="btn btn-sm {{ $view === 'week' ? 'btn-primary' : 'btn-light border' }}">
                        <i class="icofont-layout me-1"></i>Week
                    </a>
                </div>
                <button type="button" class="btn btn-primary" onclick="window.dispatchEvent(new CustomEvent('open-modal', {detail: 'createTask'}))">
                    <i class="icofont-plus me-1"></i> New
                </button>
            </div>
        </div>
    </x-slot>

    <div class="card">
        <div class="card-body">
            {{-- Toolbar: search + filters + navigation --}}
            <form method="GET" action="{{ route('calendar.index') }}" class="d-flex flex-wrap gap-2 align-items-center mb-3">
                <input type="hidden" name="view" value="{{ $view }}">
                <input type="hidden" name="date" value="{{ $date->format('Y-m-d') }}">
                <input type="hidden" name="type" value="{{ $typeFilter }}">
                <input type="hidden" name="status" value="{{ $overdueOnly ? 'overdue' : '' }}">

                <div class="position-relative">
                    <input type="text" name="search" value="{{ $search }}" placeholder="Search tasks, invoices, projects..."
                           class="form-control cal-search" style="min-width: 260px;">
                    <i class="icofont-search position-absolute top-50 translate-middle-y text-muted" style="left: 10px; font-size: 14px;"></i>
                </div>

                <div class="dropdown">
                    <button class="btn btn-light border dropdown-toggle d-flex align-items-center gap-1" type="button" data-bs-toggle="dropdown">
                        <i class="icofont-filter"></i> Filter
                        @if ($typeFilter || $overdueOnly)
                            <span class="badge bg-primary rounded-pill">{{ trim(($typeFilter ? ucfirst($typeFilter) : '').($typeFilter && $overdueOnly ? ' · ' : '').($overdueOnly ? 'Overdue' : '')) }}</span>
                        @endif
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end p-2" style="min-width: 250px;">
                        <li class="dropdown-header px-2 fs-12 text-uppercase text-muted">Type</li>
                        <li><a class="dropdown-item rounded {{ $typeFilter === null ? 'active' : '' }}" href="{{ $calUrl(['type' => null]) }}">All types</a></li>
                        @foreach (['task' => 'Tasks', 'invoice' => 'Invoices', 'project' => 'Project deadlines'] as $typeKey => $typeLabel)
                            <li><a class="dropdown-item rounded {{ $typeFilter === $typeKey ? 'active' : '' }}" href="{{ $calUrl(['type' => $typeKey]) }}">
                                <span class="cal-dot d-inline-block me-2" style="background: {{ $typeColors[$typeKey] }};"></span>{{ $typeLabel }}
                            </a></li>
                        @endforeach
                        <li><hr class="dropdown-divider"></li>
                        <li class="dropdown-header px-2 fs-12 text-uppercase text-muted">Status</li>
                        <li><a class="dropdown-item rounded {{ $overdueOnly ? 'active' : '' }}" href="{{ $calUrl(['status' => 'overdue']) }}">
                            <i class="icofont-exclamation-circle me-2 text-danger"></i>Overdue only
                        </a></li>
                        <li><a class="dropdown-item rounded {{ ! $overdueOnly ? 'active' : '' }}" href="{{ $calUrl(['status' => null]) }}">
                            <i class="icofont-check-circled me-2 text-success"></i>All statuses
                        </a></li>
                    </ul>
                </div>
                @if ($search || $typeFilter || $overdueOnly)
                    <a href="{{ route('calendar.index', ['view' => $view, 'date' => $date->format('Y-m-d')]) }}" class="btn btn-link text-decoration-none">Clear</a>
                @endif

                <div class="ms-auto d-flex align-items-center gap-2">
                    <span class="fw-semibold fs-14 me-2 d-none d-sm-inline">{{ $rangeTitle }}</span>
                    <a href="{{ $calUrl(['date' => $date->copy()->{$navBack}()->format('Y-m-d')]) }}" class="btn btn-light border btn-sm" aria-label="Previous">
                        <i class="icofont-simple-left"></i>
                    </a>
                    <a href="{{ $calUrl(['date' => today()->format('Y-m-d')]) }}" class="btn btn-light border btn-sm">Today</a>
                    <a href="{{ $calUrl(['date' => $date->copy()->{$navForward}()->format('Y-m-d')]) }}" class="btn btn-light border btn-sm" aria-label="Next">
                        <i class="icofont-simple-right"></i>
                    </a>
                </div>
            </form>

            {{-- Legend --}}
            <div class="d-flex flex-wrap gap-3 mb-3 fs-12 text-muted">
                <span><span class="cal-dot d-inline-block me-1" style="background: var(--cal-task);"></span> Task</span>
                <span><span class="cal-dot d-inline-block me-1" style="background: var(--cal-invoice);"></span> Invoice due</span>
                <span><span class="cal-dot d-inline-block me-1" style="background: var(--cal-project);"></span> Project deadline</span>
                <span><span class="cal-dot cal-dot-overdue d-inline-block me-1"></span> Overdue</span>
            </div>

            <div x-data="calendarPanel()">
                @if ($view === 'month')
                    {{-- Month grid: weeks of day cells with dots --}}
                    <div class="cal-grid cal-head-row">
                        @foreach ($dayNames as $dayName)
                            <div class="cal-dow text-center py-1">{{ $dayName }}</div>
                        @endforeach
                    </div>
                    <div class="cal-month">
                        @foreach ($weeks as $week)
                            <div class="cal-grid cal-cells-row">
                                @foreach ($week as $day)
                                    <button type="button"
                                            class="cal-cell {{ $day['inMonth'] ? '' : 'cal-out' }} {{ $day['date']->isToday() ? 'cal-today' : '' }}"
                                            @click="select('{{ $day['date']->format('Y-m-d') }}')"
                                            aria-label="{{ $day['date']->toFormattedDateString() }}">
                                        <span class="cal-daynum">{{ $day['date']->day }}</span>
                                        @if ($day['items']->isNotEmpty())
                                            <span class="cal-dots">
                                                @foreach ($day['items']->take(4) as $item)
                                                    <span class="cal-dot {{ $item['overdue'] ? 'cal-dot-overdue' : '' }}"
                                                          style="{{ $item['overdue'] ? '' : 'background: '.$typeColors[$item['type']] }}"></span>
                                                @endforeach
                                                @if ($day['items']->count() > 4)
                                                    <span class="cal-more fw-semibold">+{{ $day['items']->count() - 4 }}</span>
                                                @endif
                                            </span>
                                        @endif
                                    </button>
                                @endforeach
                            </div>
                        @endforeach
                    </div>

                    {{-- Day detail panel --}}
                    <div x-show="selected" x-cloak x-transition.opacity class="cal-day-panel border-top mt-3 pt-3">
                        <div class="d-flex align-items-center justify-content-between mb-2">
                            <h6 class="mb-0 fw-semibold" x-text="selectedLabel"></h6>
                            <button type="button" class="btn-close" @click="selected = null" aria-label="Close"></button>
                        </div>
                        <div class="d-flex flex-column gap-2">
                            <template x-for="item in selectedItems" :key="item.type + '-' + item.url">
                                <a :href="item.url" class="cal-chip" :class="item.overdue ? 'cal-chip-overdue' : ''" :style="'--chip-color: ' + item.color">
                                    <span class="cal-chip-icon"><i :class="item.icon"></i></span>
                                    <span class="flex-grow-1 cal-chip-text">
                                        <span class="d-block text-truncate fw-medium" x-text="item.title"></span>
                                        <span class="d-block text-truncate fs-11 opacity-75" x-text="item.subtitle"></span>
                                    </span>
                                    <span x-show="item.overdue" x-cloak class="cal-chip-flag">overdue</span>
                                </a>
                            </template>
                        </div>
                        <div class="mt-2 d-flex justify-content-between align-items-center">
                            <span class="text-muted fs-12" x-text="selectedItems.length + (selectedItems.length === 1 ? ' item' : ' items')"></span>
                            <button type="button" class="btn btn-link btn-sm p-0 text-decoration-none" @click="quickCreate()">
                                <i class="icofont-plus me-1"></i>New task on this day
                            </button>
                        </div>
                    </div>
                @else
                    {{-- Week view: 7 day columns with full chips --}}
                    <div class="cal-scroll">
                        <div class="cal-grid cal-grid-week">
                            @foreach ($weeks as $week)
                                @foreach ($week as $day)
                                    <div class="cal-week-col {{ $day['date']->isToday() ? 'cal-today' : '' }}">
                                        <div class="cal-week-head text-center py-2">
                                            <div class="fs-12 text-muted text-uppercase">{{ $day['date']->format('D') }}</div>
                                            <div class="fw-semibold fs-18">{{ $day['date']->day }}</div>
                                        </div>
                                        <div class="cal-week-items d-flex flex-column gap-2 p-2">
                                            @forelse ($day['items'] as $item)
                                                <a href="{{ $item['url'] }}" class="cal-chip {{ $item['overdue'] ? 'cal-chip-overdue' : '' }}"
                                                   style="--chip-color: {{ $item['overdue'] ? 'var(--cal-overdue)' : $typeColors[$item['type']] }};">
                                                    <span class="cal-chip-icon"><i class="{{ $typeIcons[$item['type']] }}"></i></span>
                                                    <span class="flex-grow-1 cal-chip-text">
                                                        <span class="d-block text-truncate fw-medium">{{ $item['title'] }}</span>
                                                        <span class="d-block text-truncate fs-11 opacity-75">{{ $item['subtitle'] }}</span>
                                                    </span>
                                                    @if ($item['overdue'])
                                                        <span class="cal-chip-flag">overdue</span>
                                                    @endif
                                                </a>
                                            @empty
                                                <div class="cal-week-empty text-muted fs-12 text-center py-3">—</div>
                                            @endforelse
                                            <button type="button" class="cal-add btn btn-sm btn-light border-0 w-100" data-date="{{ $day['date']->format('Y-m-d') }}" aria-label="Add task">
                                                <i class="icofont-plus"></i>
                                            </button>
                                        </div>
                                    </div>
                                @endforeach
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <script>
        window.__calDays = @json($dayItemsJson, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT | JSON_UNESCAPED_SLASHES);

        function calendarPanel() {
            return {
                selected: null,

                get selectedItems() {
                    return this.selected ? (window.__calDays[this.selected] || []) : [];
                },

                get selectedLabel() {
                    if (!this.selected) {
                        return '';
                    }

                    const [y, m, d] = this.selected.split('-');

                    return new Date(Date.UTC(y, m - 1, d)).toLocaleDateString(undefined, {
                        weekday: 'long',
                        year: 'numeric',
                        month: 'long',
                        day: 'numeric',
                    });
                },

                select(day) {
                    this.selected = this.selected === day ? null : day;
                },

                quickCreate() {
                    const dueInput = document.getElementById('cal-due');
                    if (dueInput && this.selected) {
                        dueInput.value = this.selected;
                    }
                    window.dispatchEvent(new CustomEvent('open-modal', { detail: 'createTask' }));
                },
            };
        }
    </script>

    {{-- Week view "+" quick-create with that day prefilled --}}
    <script>
        document.addEventListener('click', function (event) {
            const add = event.target.closest('.cal-add');
            if (!add) {
                return;
            }

            const dueInput = document.getElementById('cal-due');
            if (dueInput) {
                dueInput.value = add.dataset.date;
            }
            window.dispatchEvent(new CustomEvent('open-modal', { detail: 'createTask' }));
        });
    </script>

    <x-modal name="createTask" title="New Task" size="lg" :open="(bool) $errors->any()" :dismissible="true">
        <form id="cal-task-form" method="POST" action="{{ route('tasks.store') }}">
            @csrf
            <input type="hidden" name="from" value="calendar">
            <input type="hidden" name="view" value="{{ $view }}">
            <input type="hidden" name="focused" value="{{ $focusedDate }}">
            <div class="row g-3">
                <div class="col-md-6">
                    <label for="cal-project" class="form-label">Project <span class="text-danger">*</span></label>
                    <select id="cal-project" name="project_id" required class="form-select @error('project_id') is-invalid @enderror">
                        <option value="">Select a project</option>
                        @foreach ($projects as $project)
                            <option value="{{ $project->id }}" @selected(old('project_id') == $project->id)>{{ $project->name }}</option>
                        @endforeach
                    </select>
                    <x-input-error :messages="$errors->get('project_id')" />
                </div>
                <div class="col-md-6">
                    <label for="cal-title" class="form-label">Title <span class="text-danger">*</span></label>
                    <input id="cal-title" name="title" type="text" value="{{ old('title') }}" required
                           class="form-control @error('title') is-invalid @enderror">
                    <x-input-error :messages="$errors->get('title')" />
                </div>
                <div class="col-12">
                    <label for="cal-description" class="form-label">Description</label>
                    <textarea id="cal-description" name="description" rows="3" class="form-control @error('description') is-invalid @enderror">{{ old('description') }}</textarea>
                    <x-input-error :messages="$errors->get('description')" />
                </div>
                <div class="col-md-4">
                    <label for="cal-status" class="form-label">Status</label>
                    <select id="cal-status" name="status" class="form-select @error('status') is-invalid @enderror">
                        @foreach (['open', 'in_progress', 'done'] as $status)
                            <option value="{{ $status }}" @selected(old('status', 'open') === $status)>{{ ucfirst(str_replace('_', ' ', $status)) }}</option>
                        @endforeach
                    </select>
                    <x-input-error :messages="$errors->get('status')" />
                </div>
                <div class="col-md-4">
                    <label for="cal-priority" class="form-label">Priority</label>
                    <select id="cal-priority" name="priority" class="form-select @error('priority') is-invalid @enderror">
                        @foreach (['low', 'medium', 'high'] as $priority)
                            <option value="{{ $priority }}" @selected(old('priority', 'medium') === $priority)>{{ ucfirst($priority) }}</option>
                        @endforeach
                    </select>
                    <x-input-error :messages="$errors->get('priority')" />
                </div>
                <div class="col-md-4">
                    <label for="cal-due" class="form-label">Due on</label>
                    <input id="cal-due" name="due_on" type="date" value="{{ old('due_on', $focusedDate) }}"
                           class="form-control @error('due_on') is-invalid @enderror">
                    <x-input-error :messages="$errors->get('due_on')" />
                </div>
            </div>
        </form>
        <x-slot name="footer">
            <button type="button" class="btn btn-light" @click="$dispatch('close-modal', 'createTask')">Cancel</button>
            <button type="submit" form="cal-task-form" class="btn btn-primary"><i class="icofont-save me-1"></i> Save Task</button>
        </x-slot>
    </x-modal>
</x-app-layout>
