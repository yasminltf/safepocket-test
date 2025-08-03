<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ContactMessageMail extends Mailable
{
    use Queueable, SerializesModels;

    public string $email;
    public string $messageText;

    /**
     * Create a new message instance.
     */
    public function __construct(string $email, string $messageText)
    {
        $this->email = $email;
        $this->messageText = $messageText;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            replyTo: [$this->email],
            subject: "New Message from {{$this->email}} – [Contact Form]",
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.contact-message',
            with: [
                'email'         => $this->email,
                'messageText'   => $this->messageText
            ]
        );
    }
}
