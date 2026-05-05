<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use Illuminate\Mail\Mailables\Address;

class SendMail extends Mailable
{
    use Queueable, SerializesModels;

    public $sentData; // lưu dữ liệu được gửi đi

    /**
     * Create a new message instance.
     */
    public function __construct($thamso)
    {
        $this->sentData = $thamso;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            from: new Address('phamdophuoc@gmail.com', 'from Phước Vip Pro'),
            replyTo: [
                new Address('phamdophuoc@gmail.com', 'Pizza PMOD GAME'),
            ],
            subject: 'Yêu cầu cấp lại mật khẩu từ Pizza PMOD GAME',
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.interfaceEmail',
            with: ['sentData' => $this->sentData]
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
