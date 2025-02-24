<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;


class NewMessageNotification extends Mailable
{
    use Queueable, SerializesModels;

    public $textMessage;
    public $sender;
    public $userId;  // Add this line


    public function __construct($textMessage, $sender, $userId)
    {
        $this->textMessage = $textMessage;
        $this->sender = $sender;
        $this->userId = $userId; // Initialize $userId
    }

    public function build()
    {
        // In your build() method:
        return $this->view('emails.new_message_notification')
            ->subject('Sie haben eine neue Nachricht erhalten')
            ->with([
                'messageData' => $this->textMessage,
                'sender' => $this->sender,
                'userId' => $this->userId,   // Pass $userId to the view
            ]);
    }
}
