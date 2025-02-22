<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use App\Models\User;
use Illuminate\Support\Facades\Mail;
use App\Mail\NewMessageNotification as NewMessageMail;
use App\Notifications\NewMessageNotification;

class SendChatMessageNotification implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $recipient;
    protected $senderId;
    protected $senderName;
    protected $senderAvatar;
    protected $messageBody;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct(User $recipient, int $senderId, string $senderName, string $senderAvatar, string $messageBody)
    {
        $this->recipient = $recipient;
        $this->senderId = $senderId;
        $this->senderName = $senderName;
        $this->senderAvatar = $senderAvatar;
        $this->messageBody = $messageBody;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        // Send the database notification
        $this->recipient->notify(new NewMessageNotification([
            'sender_id' => $this->senderId,
            'sender_name' => $this->senderName,
            'sender_avatar' => $this->senderAvatar,
            'message' => $this->messageBody,
        ]));

        // Send the email notification
        try {
            Mail::to($this->recipient->email)->send(new NewMessageMail($this->senderName, $this->messageBody));
        } catch (\Exception $e) {
            \Log::error("Error sending email: " . $e->getMessage());
            // You could also retry the job here if you want:
            // $this->release(60); // Retry after 60 seconds
        }
    }
}
