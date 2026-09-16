@props(['notifications' => null, 'unreadCount' => 0])

@php
    $notifications = $notifications ?? $staxNotifications ?? collect();
    $actionable = $notifications->where('type', '!=', 'tip');
    $unreadCount = $unreadCount ?: ($staxUnreadCount ?? $notifications->reject(fn ($n) => $n->read ?? true)->count());
    $maxBadge = 99;
@endphp

<div class="dropdown topbar-item notif-dropdown">
    <a class="nav-link arrow-none nav-icon dropdown-toggle position-relative"
       data-bs-toggle="dropdown" role="button" aria-expanded="false"
       aria-label="Notifications{{ $unreadCount > 0 ? " ({$unreadCount} unread)" : '' }}">
        <i class="icofont-bell-alt"></i>
        @if ($unreadCount > 0)
            <span class="notif-badge badge rounded-pill"
                  data-notif-count="{{ $unreadCount }}">{{ $unreadCount > $maxBadge ? $maxBadge.'+' : $unreadCount }}</span>
        @endif
    </a>
    <div class="dropdown-menu dropdown-menu-end dropdown-lg py-0 notif-menu">
        <div class="notif-header px-3 py-2 d-flex align-items-center justify-content-between">
            <h6 class="my-0 fw-semibold fs-14">Notifications</h6>
            @if ($unreadCount > 0)
                <span class="badge bg-primary-subtle text-primary rounded-pill" data-notif-header-count>
                    {{ $unreadCount > $maxBadge ? $maxBadge.'+' : $unreadCount }} new
                </span>
            @else
                <span class="text-muted fs-12">All caught up</span>
            @endif
        </div>

        <div class="notif-body">
            @forelse ($notifications as $notification)
                <a @if ($notification->url) href="{{ $notification->url }}" @else href="#" onclick="return false;" @endif
                   class="notif-item d-flex align-items-start {{ $notification->read ? '' : 'is-unread' }}"
                   @unless ($notification->url) style="cursor: default;" @endunless>
                    @unless ($notification->read)
                        <span class="notif-dot" aria-hidden="true"></span>
                    @endunless
                    <span class="notif-icon flex-shrink-0" style="background: {{ $notification->color }}1a; color: {{ $notification->color }};">
                        <i class="{{ $notification->icon }}"></i>
                    </span>
                    <span class="flex-grow-1">
                        <span class="d-flex align-items-center justify-content-between gap-2">
                            <span class="notif-label fw-medium" style="color: {{ $notification->color }};">{{ $notification->label }}</span>
                        </span>
                        <span class="notif-text d-block text-body">{{ $notification->message }}</span>
                    </span>
                </a>
            @empty
                <div class="notif-empty text-center py-5">
                    <i class="icofont-bell-alt text-muted fs-24 d-block mb-2"></i>
                    <p class="text-muted mb-0">You're all caught up.</p>
                </div>
            @endforelse
        </div>

        @if ($actionable->isNotEmpty() || $unreadCount > 0)
            <div class="notif-footer px-3 py-2 d-flex align-items-center justify-content-between">
                <span class="text-muted fs-12">{{ $notifications->count() }} total</span>
                <button type="button"
                        class="btn btn-link btn-sm p-0 text-decoration-none"
                        data-notif-mark-read
                        data-url="{{ route('notifications.read') }}"
                        @if ($unreadCount === 0) disabled @endif>
                    <i class="icofont-check-circled me-1"></i>Mark all as read
                </button>
            </div>
        @endif
    </div>
</div>
