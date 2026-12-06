<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SavedPostController extends Controller
{
    public function __invoke(Request $request)
    {
        $posts = $request->user()
            ->savedPosts()
            ->with('user')
            ->latest('saved_posts.created_at')
            ->paginate(20);

        return view('saved.index', [
            'posts' => $posts,
        ]);
    }
}
