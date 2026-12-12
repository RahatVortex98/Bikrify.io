<?php

namespace App\Mail;

use App\Models\Lead;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class NewDemoRequest extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public int $tries = 3;

    public int $backoff = 60;

    public function __construct(public Lead $lead) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: "New demo request: {$this->lead->name}",
            replyTo: $this->lead->email ? [new Address($this->lead->email, $this->lead->name)] : [],
        );
    }

    public function content(): Content
    {
        // Local Bangladeshi numbers (01...) need the country code for WhatsApp links.
        $digits = preg_replace('/\D/', '', $this->lead->phone);

        return new Content(
            view: 'emails.new-demo-request',
            with: ['whatsapp' => str_starts_with($digits, '01') ? '88'.$digits : $digits],
        );
    }
}
