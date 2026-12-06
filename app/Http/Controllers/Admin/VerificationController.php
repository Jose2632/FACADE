<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Verified;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Throwable;

class VerificationController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $filter = (string) $request->query('filter', 'unverified');

        $users = User::query()
            ->when($filter === 'unverified', fn (Builder $query) => $query->whereNull('email_verified_at'))
            ->when($filter === 'verified', fn (Builder $query) => $query->whereNotNull('email_verified_at'))
            ->when($search !== '', function (Builder $query) use ($search): void {
                $query->where(function (Builder $query) use ($search): void {
                    $query->where('username', 'like', "%{$search}%")
                        ->orWhere('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(20)
            ->withQueryString();

        return view('admin.verifications.index', [
            'users' => $users,
            'search' => $search,
            'filter' => $filter,
        ]);
    }

    public function verify(Request $request, User $user): RedirectResponse
    {
        if ($user->hasVerifiedEmail()) {
            return back()->with('mensaje', 'El correo de este usuario ya estaba verificado.');
        }

        $user->markEmailAsVerified();

        event(new Verified($user));

        return back()->with('mensaje', "El correo de {$user->username} fue verificado manualmente.");
    }

    public function resend(User $user): RedirectResponse
    {
        if ($user->hasVerifiedEmail()) {
            return back()->with('error', 'El correo de este usuario ya está verificado.');
        }

        try {
            $user->sendEmailVerificationNotification();
        } catch (Throwable $exception) {
            report($exception);

            return back()->with('error', 'No se pudo enviar el correo de verificación. Revisa la configuración de correo.');
        }

        return back()->with('mensaje', "Se reenvió el correo de verificación a {$user->email}.");
    }
}
