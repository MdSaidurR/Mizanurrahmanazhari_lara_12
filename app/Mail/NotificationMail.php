<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class NotificationMail extends Mailable
{
    use Queueable, SerializesModels;

    public string $subscriberName;
    public string $emailBody;
    public string $emailSubject;

    /**
     * Create a new message instance.
     *
     * @param string $subscriberName
     * @param string $emailBody
     * @param string $emailSubject
     */
    public function __construct(string $subscriberName, string $emailBody, string $emailSubject)
    {
        $this->subscriberName = $subscriberName;
        $this->emailBody = $emailBody;
        $this->emailSubject = $emailSubject;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: $this->emailSubject,
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'admin.subscriber.mail',
            with: [
                'subscriberName' => $this->subscriberName,
                'emailBody' => $this->emailBody,
            ]
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        return [];
    }
}
