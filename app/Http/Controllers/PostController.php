<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class PostController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth')->except(['show', 'index']);
    }

    public function index(User $user)
    {
        $posts = $user->posts()->latest()->paginate(20);

        return view('dashboard', [
            'user' => $user,
            'posts' => $posts,
        ]);
    }

    public function create()
    {
        return view('posts.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'titulo' => ['required', 'max:255'],
            'descripcion' => ['required'],
            'imagen' => ['required', 'string', 'regex:/^[0-9a-fA-F-]{36}\.(jpg|jpeg|png|gif|webp)$/'],
        ]);

        $request->user()->posts()->create([
            'titulo' => $validated['titulo'],
            'descripcion' => $validated['descripcion'],
            'imagen' => $validated['imagen'],
            'user_id' => $request->user()->id,
        ]);

        return redirect()->route('post.index', $request->user()->username);
    }

    public function show(User $user, Post $post)
    {
        $post = $user->posts()->whereKey($post->getKey())->firstOrFail();

        return view('posts.show', [
            'post' => $post,
            'user' => $user,
        ]);
    }

    public function destroy(Post $post)
    {
        $this->authorize('delete', $post);

        $imagenPath = public_path('uploads/'.$post->imagen);

        if (File::exists($imagenPath)) {
            File::delete($imagenPath);
        }

        $post->delete();

        return redirect()->route('post.index', auth()->user()->username);
    }
}
