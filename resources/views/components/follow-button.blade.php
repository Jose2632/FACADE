@props(['user', 'followingIds' => null])

@auth
    @if ($user->id !== auth()->id() && auth()->user()->hasVerifiedEmail())
        @php
            $isFollowing = $followingIds !== null
                ? in_array($user->id, $followingIds)
                : auth()->user()->siguiendo($user);
        @endphp

        @if (! $isFollowing)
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
