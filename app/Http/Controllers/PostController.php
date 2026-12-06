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

    public function show(Request $request, User $user, Post $post)
    {
        $post = $user->posts()->whereKey($post->getKey())->firstOrFail();

        $this->registerVisit($request, $post);

        return view('posts.show', [
            'post' => $post,
            'user' => $user,
        ]);
    }

    public function edit(Post $post)
    {
        $this->authorize('update', $post);

        return view('posts.edit', [
            'post' => $post,
        ]);
    }

    public function update(Request $request, Post $post)
    {
        $this->authorize('update', $post);

        $validated = $request->validate([
            'titulo' => ['required', 'max:255'],
            'descripcion' => ['required'],
            'imagen' => ['nullable', 'string', 'regex:/^[0-9a-fA-F-]{36}\.(jpg|jpeg|png|gif|webp)$/'],
        ]);

        $imagenAnterior = $post->imagen;

        $post->update([
            'titulo' => $validated['titulo'],
            'descripcion' => $validated['descripcion'],
            'imagen' => $validated['imagen'] ?? $imagenAnterior,
        ]);

        if (! empty($validated['imagen']) && $validated['imagen'] !== $imagenAnterior) {
            $imagenAnteriorPath = public_path('uploads/'.$imagenAnterior);

            if (File::exists($imagenAnteriorPath)) {
                File::delete($imagenAnteriorPath);
            }
        }

        return redirect()->route('posts.show', [$post->user->username, $post]);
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

    private function registerVisit(Request $request, Post $post): void
    {
        if ($request->user()?->is($post->user)) {
            return;
        }

        $sessionKey = 'post_viewed_'.$post->getKey();

        if ($request->session()->has($sessionKey)) {
            return;
        }

        $post->increment('visitas');

        $request->session()->put($sessionKey, true);
    }
}
