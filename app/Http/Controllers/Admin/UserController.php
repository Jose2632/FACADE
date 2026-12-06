<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $status = (string) $request->query('status', '');

        $users = User::query()
            ->when($search !== '', function (Builder $query) use ($search): void {
                $query->where(function (Builder $query) use ($search): void {
                    $query->where('username', 'like', "%{$search}%")
                        ->orWhere('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->when($status === 'suspended', fn (Builder $query) => $query->whereNotNull('suspended_at'))
            ->when($status === 'unverified', fn (Builder $query) => $query->whereNull('email_verified_at'))
            ->when($status === 'admin', fn (Builder $query) => $query->where('is_admin', true))
            ->latest()
            ->paginate(20)
            ->withQueryString();

        return view('admin.users.index', [
            'users' => $users,
            'search' => $search,
            'status' => $status,
        ]);
    }

    public function suspend(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'reason' => ['required', 'string', 'max:255'],
        ]);

        abort_if($user->is($request->user()), 403, 'No puedes suspenderte a ti mismo.');
        abort_if($user->isAdmin(), 403, 'No puedes suspender a otro administrador.');

        $user->suspend($validated['reason']);

        return back()->with('mensaje', "{$user->username} fue suspendido.");
    }

    public function unsuspend(User $user): RedirectResponse
    {
        $user->unsuspend();

        return back()->with('mensaje', "{$user->username} fue reactivado.");
    }
}
