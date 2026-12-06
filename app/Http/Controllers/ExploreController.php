<?php

namespace App\Http\Controllers;

use App\Models\Post;

class ExploreController extends Controller
{
    public function __invoke()
    {
        $posts = Post::with('user')->latest()->paginate(24);

        return view('explore.index', [
            'posts' => $posts,
        ]);
    }
}
