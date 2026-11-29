@props(['notifications' => null, 'unreadCount' => 0, 'unreadMessages' => 0])

@php
    $notifications = $notifications ?? $staxNotifications ?? collect();
    $actionable = $notifications->where('type', '!=', 'tip');
    $unreadCount = $unreadCount ?: ($staxUnreadCount ?? $notifications->reject(fn ($n) => $n->read ?? true)->count());
    $unreadMessages = $unreadMessages ?? ($GLOBALS['unreadMessages'] ?? 0);
    $totalUnread = $unreadCount + $unreadMessages;
    $maxBadge = 99;
@endphp

<div class="dropdown topbar-item notif-dropdown">
    <a class="nav-link arrow-none nav-icon dropdown-toggle position-relative"
       data-bs-toggle="dropdown" role="button" aria-expanded="false"
       aria-label="Notifications{{ $unreadCount > 0 ? " ({$unreadCount} unread)" : '' }}">
        <i class="icofont-bell-alt"></i>
        @if ($totalUnread > 0)
            <span class="notif-badge badge rounded-pill"
                  data-notif-count="{{ $totalUnread }}"
                  data-message-count="{{ $unreadMessages }}"
                  aria-label="{{ $totalUnread > $maxBadge ? $maxBadge.'+' : $totalUnread }} unread notifications">{{ $totalUnread > $maxBadge ? $maxBadge.'+' : $totalUnread }}</span>
        @endif
    </a>
    <div class="dropdown-menu dropdown-menu-end dropdown-lg py-0 notif-menu">
        <div class="notif-header px-3 py-2 d-flex align-items-center justify-content-between">
            <h6 class="my-0 fw-semibold fs-14">Notifications</h6>
            @if ($totalUnread > 0)
                <span class="badge bg-primary-subtle text-primary rounded-pill" data-notif-header-count>
                    {{ $totalUnread > $maxBadge ? $maxBadge.'+' : $totalUnread }} new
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

        @if ($unreadMessages > 0)
            <div class="px-3 py-1 border-top">
                <a href="{{ route('messages.index') }}" class="notif-item d-flex align-items-center text-body text-decoration-none">
                    <span class="notif-icon flex-shrink-0" style="background: #22c55e1a; color: #22c55e;">
                        <i class="icofont-envelope"></i>
                    </span>
                    <span class="flex-grow-1">
                        <span class="d-block">
                            <span class="notif-label fw-medium text-success">New Messages</span>
                        </span>
                        <span class="notif-text d-block text-muted small">{{ $unreadMessages }} unread message{{ $unreadMessages !== 1 ? 's' : '' }}</span>
                    </span>
                </a>
            </div>
        @endif

        @if ($actionable->isNotEmpty() || $unreadCount > 0 || $unreadMessages > 0)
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
