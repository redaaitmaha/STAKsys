@extends('portal.layouts.app')

@section('title', 'Messages')

@section('content')
    <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
        <div>
            <h4 class="mb-0 fw-semibold">Messages</h4>
            <p class="text-muted mb-0">Talk to your agency in real time.</p>
        </div>
    </div>

    <div class="messages-layout">
        @include('messages.partials.conversation-list', [
            'conversations' => $conversations,
            'activeConversation' => $activeConversation,
            'routePrefix' => 'portal.messages',
            'viewerIsAgency' => false,
        ])

        @if ($activeConversation)
            @include('messages.partials.thread', [
                'conversation' => $activeConversation,
                'viewer' => $client,
                'viewerIsAgency' => false,
                'routePrefix' => 'portal.messages',
            ])
        @else
            <div class="messages-pane">
                <div class="msg-empty-state">
                    <x-empty-state
                        title="No conversation selected"
                        message="Pick a thread on the left to read and reply."
                        icon="icofont-envelope"
                    />
                </div>
            </div>
        @endif
    </div>
@endsection
