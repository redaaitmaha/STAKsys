<?php

namespace App\Http\Requests;

use App\Models\Client;
use App\Models\Conversation;
use App\Support\ConversationStarter;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;

class StoreMessageRequest extends FormRequest
{
    private ?Conversation $resolved = null;

    public function authorize(): bool
    {
        // Authorisation happens in conversation(), where the target
        // conversation (or client) is known.
        return true;
    }

    public function rules(): array
    {
        return [
            'conversation_id' => ['nullable', 'integer', 'exists:conversations,id'],
            'client_id' => ['nullable', 'integer', 'exists:clients,id'],
            'subject' => ['nullable', 'string', 'max:180'],
            'body' => ['nullable', 'string', 'max:5000'],
            'attachment' => ['nullable', 'file', 'max:'.config('stax.messages.attachment_max_kb', 10240), 'mimes:jpg,jpeg,png,gif,webp,pdf,doc,docx,xls,xlsx,csv,txt,zip'],
        ];
    }

    public function after(): array
    {
        return [
            function (Validator $validator) {
                if (! $this->filled('conversation_id') && ! $this->filled('client_id')) {
                    $validator->errors()->add('conversation_id', 'Pick a conversation or a client.');
                }

                if (blank($this->input('body')) && ! $this->hasFile('attachment')) {
                    $validator->errors()->add('body', 'Write a message or attach a file.');
                }
            },
        ];
    }

    /**
     * The conversation the message lands in, created on demand and
     * authorised against the current staff user.
     */
    public function conversation(): Conversation
    {
        if ($this->resolved) {
            return $this->resolved;
        }

        $user = $this->user();

        if ($this->filled('conversation_id')) {
            $conversation = Conversation::findOrFail($this->integer('conversation_id'));

            Gate::forUser($user)->authorize('reply', $conversation);
            ConversationStarter::addParticipant($conversation, $user);

            return $this->resolved = $conversation;
        }

        $client = Client::findOrFail($this->integer('client_id'));

        Gate::forUser($user)->authorize('create', [Conversation::class, $client]);

        return $this->resolved = ConversationStarter::forClient($user, $client, $this->input('subject'));
    }
}
