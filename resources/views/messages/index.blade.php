<x-app-layout>
    @section('title', 'Messages')

    <x-slot name="header">
        <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
            <div>
                <h4 class="mb-0 fw-semibold">Messages</h4>
                <p class="text-muted mb-0">Conversations with your clients, in real time.</p>
            </div>
            <button type="button"
                    class="btn btn-primary"
                    onclick="window.dispatchEvent(new CustomEvent('open-modal', {detail: 'startConversation'}))">
                <i class="icofont-plus me-1"></i> New Message
            </button>
        </div>
    </x-slot>

    <div x-data="{ loading: true }" x-init="window.setTimeout(() => loading = false, 350)">
        <div x-show="loading" class="card">
            <div class="card-body">
                <x-skeleton variant="table-row" count="6" />
            </div>
        </div>

        <div x-show="!loading" x-cloak>
            <div class="messages-layout">
                @include('messages.partials.conversation-list', [
                    'conversations' => $conversations,
                    'activeConversation' => $activeConversation,
                    'routePrefix' => 'messages',
                    'viewerIsAgency' => true,
                ])

                @if ($activeConversation)
                    @include('messages.partials.thread', [
                        'conversation' => $activeConversation,
                        'viewer' => auth()->user(),
                        'viewerIsAgency' => true,
                        'routePrefix' => 'messages',
                    ])
                @else
                    <div class="messages-pane">
                        <div class="msg-empty-state">
                            <x-empty-state
                                title="Pick a conversation"
                                message="Choose a client on the left, or start a new message."
                                icon="icofont-envelope"
                                trigger="startConversation"
                                actionLabel="+ New Message"
                            />
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <x-modal name="startConversation" title="New Message" size="lg" :dismissible="true">
        {{--
            Creating the thread and the first message separately keeps the
            composer in one place: this form just opens the conversation and
            drops the user into it.
        --}}
        <form id="start-conversation-form" method="POST" action="{{ route('messages.start') }}">
            @csrf
            <div class="mb-3">
                <label for="client_id" class="form-label">To</label>
                <x-ui.combobox
                    name="client_id"
                    :options="$clients"
                    placeholder="Select a client"
                    aria-label="Client"
                    required
                />
                <x-input-error :messages="$errors->get('client_id')" />
            </div>
            <div class="mb-0">
                <label for="subject" class="form-label">Subject (optional)</label>
                <input type="text" id="subject" name="subject" class="form-control" maxlength="180"
                       placeholder="Optional — what is this about?">
            </div>
        </form>
        <x-slot name="footer">
            <button type="button" class="btn btn-light" @click="$dispatch('close-modal', 'startConversation')">Cancel</button>
            <x-ui.submit-button form="start-conversation-form" icon="envelope" label="Start Conversation" />
        </x-slot>
    </x-modal>
</x-app-layout>
