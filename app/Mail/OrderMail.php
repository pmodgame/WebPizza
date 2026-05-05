<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class OrderMail extends Mailable
{
    use Queueable, SerializesModels;

    public $bill;
    public $subject;
    public $content_message;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($bill, $subject, $content_message)
    {
        $this->bill = $bill;
        $this->subject = $subject;
        $this->content_message = $content_message;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->subject($this->subject)
                    ->view('emails.order_notification');
    }
}
