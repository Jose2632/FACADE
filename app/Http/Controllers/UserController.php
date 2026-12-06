<?php

namespace App\Http\Controllers;

use App\Models\User;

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
}
