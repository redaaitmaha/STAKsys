<?php

namespace App\Mail;

use App\Models\Client;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class WelcomeToPortal extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public Client $client,
        public string $setupUrl,
    ) {
        $this->client->loadMissing('staff');
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Welcome to the '.$this->agencyName().' client portal',
        );
    }

    public function content(): Content
    {
        return new Content(
            markdown: 'mail.welcome-to-portal',
            with: [
                'client' => $this->client,
                'agency' => $this->agencyName(),
                'setupUrl' => $this->setupUrl,
                'portalUrl' => route('portal.login'),
            ],
        );
    }

    private function agencyName(): string
    {
        return $this->client->staff?->brand_name
            ?? $this->client->staff?->name
            ?? config('app.name', 'STAK');
    }
}
