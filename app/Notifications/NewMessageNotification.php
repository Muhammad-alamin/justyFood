<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue; // Remove this line
use Illuminate\Notifications\Notification;

class NewMessageNotification extends Notification // Remove "implements ShouldQueue"
{
    use Queueable;

    private $messageData;

    /**
     * Create a new notification instance.
     *
     * @return void
     */
    public function __construct(array $messageData)
    {
        $this->messageData = $messageData;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @param  mixed  $notifiable
     * @return array
     */
    public function via($notifiable)
    {
        return ['database'];  // We'll store it in the database
    }

    /**
     * Get the array representation of the notification.
     *
     * @param  mixed  $notifiable
     * @return array
     */
    public function toArray($notifiable)
    {
        return [
            'sender_id' => $this->messageData['sender_id'],
            'sender_name' => $this->messageData['sender_name'],
            'sender_avatar' => $this->messageData['sender_avatar'],
            'message' => $this->messageData['message'], // Or any other message data you need
        ];
    }
}
