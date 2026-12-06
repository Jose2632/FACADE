<?php

namespace App\Livewire;

use Livewire\Component;

class SavePost extends Component
{
    public $post;

    public $isSaved;

    public function mount($post)
    {
        abort_if(auth()->guest(), 403);

        $this->post = $post;
        $this->isSaved = $post->isSavedBy(auth()->user());
    }

    public function toggle()
    {
        abort_if(auth()->guest(), 403);
        abort_unless(auth()->user()->hasVerifiedEmail(), 403);

        $this->post->savedBy()->toggle(auth()->id());

        $this->isSaved = $this->post->isSavedBy(auth()->user());
    }

    public function render()
    {
        return view('livewire.save-post');
    }
}
