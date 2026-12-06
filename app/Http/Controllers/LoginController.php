<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Str;

class LoginController extends Controller
{
    public function index()
    {
        return view('/auth.login');
    }

    public function store(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        $credentials['email'] = Str::lower(trim($credentials['email']));

        if (! auth()->attempt($credentials, $request->boolean('remember'))) {
            return back()->with('mensaje', 'Credenciales Incorrectas')->withInput($request->only('email'));
        }

        if (auth()->user()->isSuspended()) {
            auth()->logout();

            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return back()
                ->with('error', 'Tu cuenta está suspendida. Contacta al equipo de soporte si crees que es un error.')
                ->withInput($request->only('email'));
        }

        $request->session()->regenerate();

        return redirect()->intended(route('post.index', auth()->user()->username));
    }
}
