<?php

namespace App\Livewire;

use App\Models\Comentario;
use App\Models\Post;
use App\Notifications\NewComment;
use Illuminate\Support\Facades\Gate;
use Livewire\Component;
use Livewire\WithPagination;

class Comments extends Component
{
    use WithPagination;

    public $post;

    public $comentario = '';

    public function mount(Post $post)
    {
        $this->post = $post;
    }

    public function store()
    {
        abort_if(auth()->guest(), 403);
        abort_unless(auth()->user()->hasVerifiedEmail(), 403);

        $this->validate([
            'comentario' => ['required', 'string', 'max:255'],
        ]);

        $comentario = Comentario::create([
            'user_id' => auth()->id(),
            'post_id' => $this->post->id,
            'comentario' => $this->comentario,
        ]);

        if ($this->post->user_id !== auth()->id()) {
            $this->post->user->notify(new NewComment(auth()->user(), $this->post, $comentario->comentario));
        }

        $this->comentario = '';

        $this->resetPage();

        session()->flash('mensaje', 'Tu comentario fue ingresado correctamente');
    }

    public function delete(int $comentarioId)
    {
        $comentario = $this->post->comentarios()->findOrFail($comentarioId);

        Gate::authorize('delete', $comentario);

        $comentario->delete();

        $this->resetPage();
    }

    public function render()
    {
        return view('livewire.comments', [
            'comentarios' => $this->post->comentarios()->with('user')->latest()->paginate(10),
        ]);
    }
}
