<?php

namespace App\Notifications;

use App\Models\User;
use Illuminate\Notifications\Notification;

class NewFollower extends Notification
{
    public function __construct(public User $follower) {}

    /**
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'type' => 'follow',
            'username' => $this->follower->username,
            'message' => "{$this->follower->username} empezó a seguirte",
            'url' => route('post.index', $this->follower->username),
        ];
    }
}
