<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Notifications\NewFollower;
use Illuminate\Http\Request;

class FollowerController extends Controller
{
    public function store(Request $request, User $user)
    {
        if ($request->user()->is($user)) {
            return back()->with('mensaje', 'No puedes seguirte a ti mismo');
        }

        $result = $user->followers()->syncWithoutDetaching([$request->user()->id]);

        if ($result['attached'] !== []) {
            $user->notify(new NewFollower($request->user()));
        }

        return back();
    }

    public function destroy(Request $request, User $user)
    {
        $user->followers()->detach($request->user()->id);

        return back();
    }
}
