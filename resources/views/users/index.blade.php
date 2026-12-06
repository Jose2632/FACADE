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

    <x-user-list :users="$users" :following-ids="$followingIds" empty-message="Sin usuarios todavía" />
</div>
@endsection
