<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function followers(User $user)
    {
        $users = $user->followers()->paginate(20);

        return view('users.index', [
            'user' => $user,
            'users' => $users,
            'title' => 'Seguidores',
        ]);
    }

    public function following(User $user)
    {
        $users = $user->following()->paginate(20);

        return view('users.index', [
            'user' => $user,
            'users' => $users,
            'title' => 'Siguiendo',
        ]);
    }

    public function search(Request $request)
    {
        $query = trim((string) $request->query('q', ''));

        $users = User::query()
            ->when($query !== '', function ($builder) use ($query) {
                $builder->where(function ($builder) use ($query) {
                    $builder->where('username', 'like', "%{$query}%")
                        ->orWhere('name', 'like', "%{$query}%");
                });
            })
            ->orderBy('username')
            ->paginate(20)
            ->withQueryString();

        return view('users.search', [
            'users' => $users,
            'query' => $query,
        ]);
    }
}
