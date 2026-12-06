@props(['user'])

@auth
    @if ($user->id !== auth()->id())
        @if (! auth()->user()->siguiendo($user))
            <form action="{{ route('users.follow', $user) }}" method="POST">
                @csrf
                <flux:button type="submit" variant="primary" size="sm">
                    Seguir
                </flux:button>
            </form>
        @else
            <form action="{{ route('users.unfollow', $user) }}" method="POST">
                @method('DELETE')
                @csrf
                <flux:button type="submit" variant="ghost" size="sm">
                    Dejar de seguir
                </flux:button>
            </form>
        @endif
    @endif
@endauth
