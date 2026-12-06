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

            <x-report-button type="user" :model="$user" />
        </div>

        <div class="flex flex-wrap items-center justify-center gap-3">
            <a href="{{ route('users.followers', $user) }}" class="inline-flex">
                <flux:badge color="zinc" size="lg" class="gap-1">
                    <span class="font-semibold">{{ $user->followers_count }}</span>
                    <span class="font-normal">@choice('Seguidor|Seguidores', $user->followers_count)</span>
                </flux:badge>
            </a>
            <a href="{{ route('users.following', $user) }}" class="inline-flex">
                <flux:badge color="zinc" size="lg" class="gap-1">
                    <span class="font-semibold">{{ $user->following_count }}</span>
                    <span class="font-normal">Siguiendo</span>
                </flux:badge>
            </a>
            <flux:badge color="zinc" size="lg" class="gap-1">
                <span class="font-semibold">{{ $user->posts_count }}</span>
                <span class="font-normal">Posts</span>
            </flux:badge>
        </div>

        @auth
            <x-follow-button :user="$user" />
        @endauth
    </div>
</div>

<section class="mt-12">
    <flux:heading size="lg" class="mb-8 text-center">Publicaciones</flux:heading>

    <x-listar-post :posts="$posts" />
</section>
@endsection
