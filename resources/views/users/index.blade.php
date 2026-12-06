@extends('layouts.app')

@section('titulo', $title . ' de ' . $user->username)

@section('contenido')
<div class="mx-auto max-w-2xl space-y-4">
    <div class="flex items-center justify-between gap-4">
        <flux:heading size="lg">{{ $title }}</flux:heading>
        <flux:link href="{{ route('post.index', $user) }}">
            Volver al perfil
        </flux:link>
    </div>

    @forelse ($users as $listedUser)
        <flux:card class="flex items-center justify-between gap-4 p-4">
            <div class="flex min-w-0 items-center gap-3">
                <flux:avatar
                    circle
                    size="md"
                    :src="$listedUser->imagen ? asset('perfiles/' . $listedUser->imagen) : null"
                    :name="$listedUser->username"
                />

                <flux:link href="{{ route('post.index', $listedUser) }}" class="truncate font-semibold">
                    {{ $listedUser->username }}
                </flux:link>
            </div>

            <x-follow-button :user="$listedUser" />
        </flux:card>
    @empty
        <flux:callout icon="users" class="mx-auto max-w-xl">
            <flux:callout.heading>Sin usuarios todavía</flux:callout.heading>
        </flux:callout>
    @endforelse

    @if ($users->hasPages())
        <div class="pt-2">
            <x-pagination :paginator="$users" />
        </div>
    @endif
</div>
@endsection
