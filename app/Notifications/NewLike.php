<?php

namespace App\Notifications;

use App\Models\Post;
use App\Models\User;
use Illuminate\Notifications\Notification;

class NewLike extends Notification
{
    public function __construct(public User $user, public Post $post) {}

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
            'type' => 'like',
            'username' => $this->user->username,
            'post_id' => $this->post->id,
            'post_titulo' => $this->post->titulo,
            'message' => "{$this->user->username} le dio me gusta a tu publicación",
            'url' => route('posts.show', [$this->post->user->username, $this->post]),
        ];
    }
}
