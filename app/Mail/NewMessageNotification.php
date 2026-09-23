<?php

namespace App\Mail;

use App\Models\ConversationParticipant;
use App\Models\Message;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class NewMessageNotification extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public ConversationParticipant $participant,
        public Message $message,
    ) {
        $this->message->loadMissing('sender', 'conversation');
        $this->participant->loadMissing('conversation');
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'New message from '.$this->message->senderName(),
        );
    }

    public function content(): Content
    {
        $isAgencyRecipient = $this->participant->isAgency();

        return new Content(
            markdown: 'mail.new-message-notification',
            with: [
                'senderName' => $this->message->senderName(),
                'conversation' => $this->participant->conversation,
                'excerpt' => str($this->message->body)->limit(240)->toString(),
                'threadUrl' => $isAgencyRecipient
                    ? route('messages.show', $this->participant->conversation)
                    : route('portal.messages.show', $this->participant->conversation),
            ],
        );
    }
}
