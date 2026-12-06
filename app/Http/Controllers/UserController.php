<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function followers(User $user)
    {
        $users = $user->followers()->visible()->paginate(20);

        return view('users.index', [
            'user' => $user,
            'users' => $users,
            'title' => 'Seguidores',
            'followingIds' => $this->followingIds(),
        ]);
    }

    public function following(User $user)
    {
        $users = $user->following()->visible()->paginate(20);

        return view('users.index', [
            'user' => $user,
            'users' => $users,
            'title' => 'Siguiendo',
            'followingIds' => $this->followingIds(),
        ]);
    }

    public function search(Request $request)
    {
        $query = trim((string) $request->query('q', ''));

        $users = User::query()
            ->visible()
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
            'followingIds' => $this->followingIds(),
        ]);
    }

    /**
     * @return array<int, int>
     */
    private function followingIds(): array
    {
        return auth()->check()
            ? auth()->user()->following()->pluck('users.id')->all()
            : [];
    }
}
