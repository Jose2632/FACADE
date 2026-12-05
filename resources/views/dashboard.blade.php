@extends('layouts.app')

@section('titulo', $user->username)

@section('contenido')
<div class="mx-auto flex max-w-4xl flex-col items-center gap-8 md:flex-row md:justify-center">
    <div class="shrink-0">
        <flux:avatar
            circle
            size="xl"
            class="size-40!"
            :src="$user->imagen ? asset('perfiles/' . $user->imagen) : null"
            :name="$user->username"
        />
    </div>

    <div class="flex flex-col items-center gap-4 md:items-start">
        <div class="flex items-center gap-2">
            <flux:heading size="lg">{{ $user->username }}</flux:heading>

            @auth
                @if ($user->id === auth()->user()->id)
                    <flux:button
                        href="{{ route('perfil.index') }}"
                        variant="ghost"
                        size="sm"
                        icon="pencil-square"
                        tooltip="Editar perfil"
                    />
                @endif
            @endauth
        </div>

        <div class="flex flex-wrap items-center justify-center gap-3">
            <flux:badge color="zinc" size="lg" class="gap-1">
                <span class="font-semibold">{{ $user->followers->count() }}</span>
                <span class="font-normal">@choice('Seguidor|Seguidores', $user->followers->count())</span>
            </flux:badge>
            <flux:badge color="zinc" size="lg" class="gap-1">
                <span class="font-semibold">{{ $user->following->count() }}</span>
                <span class="font-normal">Siguiendo</span>
            </flux:badge>
            <flux:badge color="zinc" size="lg" class="gap-1">
                <span class="font-semibold">{{ $user->posts->count() }}</span>
                <span class="font-normal">Posts</span>
            </flux:badge>
        </div>

        @auth
            @if ($user->id !== auth()->user()->id)
                @if (!$user->siguiendo(auth()->user()))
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
                        <flux:button type="submit" variant="danger" size="sm">
                            Dejar de Seguir
                        </flux:button>
                    </form>
                @endif
            @endif
        @endauth
    </div>
</div>

<section class="mt-12">
    <flux:heading size="lg" class="mb-8 text-center">Publicaciones</flux:heading>

    <x-listar-post :posts="$posts" />
</section>
@endsection
