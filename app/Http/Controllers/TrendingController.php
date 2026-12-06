<?php

namespace App\Http\Controllers;

use App\Models\Post;

class TrendingController extends Controller
{
    public function __invoke()
    {
        $posts = Post::with('user')
            ->fromVisibleUsers()
            ->withCount('likes')
            ->orderByDesc('likes_count')
            ->orderByDesc('created_at')
            ->paginate(24);

        return view('trending.index', [
            'posts' => $posts,
        ]);
    }
}
