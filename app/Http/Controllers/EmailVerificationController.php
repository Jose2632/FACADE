<?php

namespace App\Http\Controllers;

use Illuminate\Auth\Events\Verified;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Throwable;

class EmailVerificationController extends Controller
{
    public function notice(Request $request): View|RedirectResponse
    {
        if ($request->user()->hasVerifiedEmail()) {
            return redirect()->route('home');
        }

        return view('auth.verify-email');
    }

    public function verify(Request $request, string $id, string $hash): RedirectResponse
    {
        $user = $request->user();

        abort_unless(hash_equals((string) $id, (string) $user->getKey()), 403);
        abort_unless(hash_equals($hash, sha1($user->getEmailForVerification())), 403);

        if ($user->hasVerifiedEmail()) {
            return redirect()->intended(route('home'));
        }

        $user->markEmailAsVerified();

        event(new Verified($user));

        return redirect()->intended(route('home'))
            ->with('mensaje', 'Tu correo fue verificado correctamente.');
    }

    public function send(Request $request): RedirectResponse
    {
        if ($request->user()->hasVerifiedEmail()) {
            return redirect()->route('home');
        }

        try {
            $request->user()->sendEmailVerificationNotification();
        } catch (Throwable $exception) {
            report($exception);

            return back()->with('error', 'No pudimos enviar el correo de verificación. Inténtalo de nuevo más tarde.');
        }

        return back()->with('mensaje', 'Te enviamos un nuevo enlace de verificación.');
    }
}
