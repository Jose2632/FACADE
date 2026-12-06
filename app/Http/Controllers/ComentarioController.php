<?php

namespace App\Http\Controllers;

use App\Models\Comentario;
use App\Models\Post;
use App\Models\User;
use App\Notifications\NewComment;
use Illuminate\Http\Request;

class ComentarioController extends Controller
{
    public function store(Request $request, User $user, Post $post)
    {
        $post = $user->posts()->whereKey($post->getKey())->firstOrFail();

        $validated = $request->validate([
            'comentario' => ['required', 'string', 'max:255'],
        ]);

        $comentario = Comentario::create([
            'user_id' => $request->user()->id,
            'post_id' => $post->id,
            'comentario' => $validated['comentario'],
        ]);

        if ($post->user_id !== $request->user()->id) {
            $post->user->notify(new NewComment($request->user(), $post, $comentario->comentario));
        }

        return back()->with('mensaje', 'Tu comentario fue ingresado correctamente');
    }
}
