<?php

namespace App\Notifications;

use App\Models\Post;
use App\Models\User;
use Illuminate\Notifications\Notification;

class NewComment extends Notification
{
    public function __construct(
        public User $user,
        public Post $post,
        public string $comment,
    ) {}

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
            'type' => 'comment',
            'username' => $this->user->username,
            'post_id' => $this->post->id,
            'post_titulo' => $this->post->titulo,
            'comment' => $this->comment,
            'message' => "{$this->user->username} comentó tu publicación",
            'url' => route('posts.show', [$this->post->user->username, $this->post]),
        ];
    }
}
