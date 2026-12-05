<?php

namespace App\Livewire;

use App\Models\Comentario;
use App\Models\Post;
use Livewire\Component;

class Comments extends Component
{
    public $post;

    public $comentario;

    public $comentarios;

    public function mount(Post $post)
    {
        $this->post = $post;
        $this->comentarios = $post->comentarios()->with('user')->latest()->get();
    }

    public function store()
    {
        abort_if(auth()->guest(), 403);

        $this->validate([
            'comentario' => ['required', 'string', 'max:255'],
        ]);

        Comentario::create([
            'user_id' => auth()->id(),
            'post_id' => $this->post->id,
            'comentario' => $this->comentario,
        ]);

        session()->flash('mensaje', 'Tu comentario fue ingresado correctamente');

        $this->comentario = '';

        $this->comentarios = $this->post->comentarios()->with('user')->latest()->get();
    }

    public function render()
    {
        return view('livewire.comments');
    }
}
