@php
    use Illuminate\Support\Str;

    $activeConversation ??= null;
    $routePrefix ??= 'messages';
    $viewerIsAgency ??= true;
@endphp

<div class="messages-list">
    <div class="messages-list-header d-flex align-items-center justify-content-between">
        <h6 class="mb-0 fw-semibold fs-13">Conversations</h6>
        <span class="text-muted fs-12">{{ $conversations->count() }}</span>
    </div>

    <div class="messages-list-body">
        @forelse ($conversations as $conversation)
            @php
                $preview = $conversation->latestMessage;
                $unread = (int) ($conversation->unread_count ?? $conversation->unreadCount());
                $client = $conversation->resolveClient();
                $isActive = $activeConversation && $activeConversation->id === $conversation->id;

                if ($viewerIsAgency) {
                    $heading = $client?->name ?? $conversation->displayName();
                    $subheading = $conversation->conversationable instanceof \App\Models\Project
                        ? $conversation->conversationable->name
                        : ($client?->company ?: $conversation->subject);
                } else {
                    $heading = $conversation->subject
                        ?: ($client?->staff?->brand_name ?? $client?->staff?->name ?? 'Your agency');
                    $subheading = $conversation->conversationable instanceof \App\Models\Project
                        ? $conversation->conversationable->name
                        : null;
                }

                $initials = Str::of($heading)->explode(' ')->take(2)
                    ->map(fn ($part) => Str::upper(Str::substr($part, 0, 1)))->implode('');
            @endphp

            <a href="{{ route($routePrefix.'.show', $conversation) }}"
               class="conversation-item {{ $isActive ? 'is-active' : '' }}"
               aria-current="{{ $isActive ? 'true' : 'false' }}">
                <span class="conversation-avatar">{{ $initials ?: '?' }}</span>

                <span class="conversation-main">
                    <span class="d-flex align-items-center justify-content-between gap-2">
                        <span class="conversation-name text-truncate">{{ $heading }}</span>
                        <span class="conversation-time">
                            {{ $preview?->created_at?->diffForHumans(short: true) }}
                        </span>
                    </span>

                    @if ($subheading)
                        <span class="conversation-preview d-block">{{ $subheading }}</span>
                    @endif

                    <span class="d-flex align-items-center justify-content-between gap-2 mt-1">
                        <span class="conversation-preview">
                            @if ($preview)
                                {{ $preview->isFromAgency() === $viewerIsAgency ? 'You: ' : '' }}{{ Str::limit($preview->body ?: 'Attachment', 42) }}
                            @else
                                No messages yet
                            @endif
                        </span>

                        @if ($unread > 0)
                            <span class="conversation-unread">{{ $unread > 99 ? '99+' : $unread }}</span>
                        @endif
                    </span>
                </span>
            </a>
        @empty
            <div class="messages-list-empty">
                <i class="icofont-envelope fs-24 d-block mb-2"></i>
                <p class="mb-0 fs-13">No conversations yet.</p>
            </div>
        @endforelse
    </div>
</div>
