@extends('layouts.app')

@section('titulo', 'Buscar usuarios')

@section('descripcion', 'Encuentra a otros fotógrafos y usuarios de Facade.')

@section('contenido')
<div class="mx-auto max-w-2xl space-y-6">
    <form action="{{ route('users.search') }}" method="GET" class="flex flex-col gap-3 sm:flex-row">
        <flux:input
            name="q"
            :value="$query"
            icon="magnifying-glass"
            placeholder="Buscar por nombre o usuario"
            class="flex-1"
            autofocus
        />

        <flux:button type="submit" variant="primary" icon="magnifying-glass">
            Buscar
        </flux:button>
    </form>

    @if ($query === '')
        <flux:callout icon="magnifying-glass" class="mx-auto max-w-xl">
            <flux:callout.heading>Busca usuarios</flux:callout.heading>
            <flux:callout.text>
                Escribe un nombre o nombre de usuario para empezar.
            </flux:callout.text>
        </flux:callout>
    @else
        <flux:text size="sm" class="block text-zinc-500">
            {{ $users->total() }} {{ \Illuminate\Support\Str::plural('resultado', $users->total()) }} para "{{ $query }}"
        </flux:text>

        <x-user-list :users="$users" :following-ids="$followingIds" :empty-message="'No se encontraron usuarios para «' . $query . '».'" />
    @endif
</div>
@endsection
