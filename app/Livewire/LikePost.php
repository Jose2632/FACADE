<?php

namespace App\Livewire;

use App\Notifications\NewLike;
use Livewire\Component;

class LikePost extends Component
{
    public $post;

    public $isLiked;

    public $likes;

    public function mount($post)
    {
        abort_if(auth()->guest(), 403);

        $this->post = $post;
        $this->isLiked = $post->checkLike(auth()->user());
        $this->likes = $post->likes()->count();
    }

    public function like()
    {
        abort_if(auth()->guest(), 403);
        abort_unless(auth()->user()->hasVerifiedEmail(), 403);

        if ($this->post->checkLike(auth()->user())) {
            $this->post->likes()->where('user_id', auth()->id())->delete();
        } else {
            $like = $this->post->likes()->firstOrCreate(['user_id' => auth()->id()]);

            if ($like->wasRecentlyCreated && $this->post->user_id !== auth()->id()) {
                $this->post->user->notify(new NewLike(auth()->user(), $this->post));
            }
        }

        $this->isLiked = $this->post->checkLike(auth()->user());
        $this->likes = $this->post->likes()->count();
    }

    public function render()
    {
        return view('livewire.like-post');
    }
}
