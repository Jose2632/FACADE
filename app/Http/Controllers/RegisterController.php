<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;
use Throwable;

class RegisterController extends Controller
{
    public function index()
    {
        return view('/auth.register');
    }

    public function store(Request $request)
    {
        $request->merge([
            'username' => Str::slug((string) $request->input('username')),
            'email' => Str::lower(trim((string) $request->input('email'))),
        ]);

        $validated = $request->validate([
            'name' => ['required', 'max:30'],
            'username' => ['required', 'unique:users', 'min:3', 'max:20'],
            'email' => ['required', 'unique:users', 'email', 'max:60'],
            'password' => ['required', 'confirmed', Password::defaults()],
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'username' => $validated['username'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
        ]);

        try {
            event(new Registered($user));
        } catch (Throwable $exception) {
            report($exception);

            session()->flash('error', 'Tu cuenta fue creada, pero no pudimos enviar el correo de verificación. Puedes reenviarlo desde tu cuenta.');
        }

        auth()->login($user);

        $request->session()->regenerate();

        return redirect()->route('post.index', $user->username);
    }
}
