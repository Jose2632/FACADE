@extends('layouts.app')

@section('titulo', 'Verificaciones')

@section('contenido')
<x-admin-nav />

@php
    $filters = [
        'unverified' => 'Sin verificar',
        'verified' => 'Verificados',
        'all' => 'Todos',
    ];
@endphp

<div class="space-y-6">
    <flux:callout icon="envelope">
        <flux:callout.heading>Verificación manual</flux:callout.heading>
        <flux:callout.text>
            Si el correo de verificación no llega, puedes reenviarlo o verificar la cuenta manualmente.
            Usa la verificación manual solo después de confirmar la identidad del usuario por otro medio.
        </flux:callout.text>
    </flux:callout>

    <div class="flex flex-col gap-3 md:flex-row md:items-center md:justify-between">
        <form method="GET" action="{{ route('admin.verifications.index') }}" class="flex flex-1 gap-2">
            <input type="hidden" name="filter" value="{{ $filter }}">

            <div class="flex-1">
                <flux:input
                    name="q"
                    :value="$search"
                    icon="magnifying-glass"
                    placeholder="Buscar por usuario, nombre o correo"
                />
            </div>

            <flux:button type="submit" variant="primary">Buscar</flux:button>
        </form>
    </div>

    <div class="flex flex-wrap items-center gap-2">
        @foreach ($filters as $value => $label)
            <flux:button
                href="{{ route('admin.verifications.index', array_filter(['q' => $search, 'filter' => $value])) }}"
                size="sm"
                variant="{{ $filter === $value ? 'primary' : 'ghost' }}"
            >
                {{ $label }}
            </flux:button>
        @endforeach
    </div>

    @if ($users->isEmpty())
        <flux:callout icon="check-circle" variant="success">
            <flux:callout.text>No hay usuarios que coincidan con este filtro.</flux:callout.text>
        </flux:callout>
    @else
        <flux:table>
            <flux:table.columns>
                <flux:table.column>Usuario</flux:table.column>
                <flux:table.column>Correo</flux:table.column>
                <flux:table.column>Estado</flux:table.column>
                <flux:table.column>Registro</flux:table.column>
                <flux:table.column>Acciones</flux:table.column>
            </flux:table.columns>

            <flux:table.rows>
                @foreach ($users as $user)
                    <flux:table.row :key="$user->id">
                        <flux:table.cell>
                            <div class="flex items-center gap-3">
                                <flux:avatar
                                    circle
                                    size="sm"
                                    :src="$user->imagen ? asset('perfiles/' . $user->imagen) : null"
                                    :name="$user->username"
                                />
                                <div class="min-w-0">
                                    <flux:link href="{{ route('post.index', $user) }}" class="block truncate font-medium">
                                        {{ $user->username }}
                                    </flux:link>
                                    <flux:text size="sm" class="block truncate text-zinc-500">{{ $user->name }}</flux:text>
                                </div>
                            </div>
                        </flux:table.cell>
                        <flux:table.cell>{{ $user->email }}</flux:table.cell>
                        <flux:table.cell>
                            @if ($user->hasVerifiedEmail())
                                <flux:badge size="sm" color="green">Verificado</flux:badge>
                            @else
                                <flux:badge size="sm" color="amber">Sin verificar</flux:badge>
                            @endif

                            @if ($user->isSuspended())
                                <flux:badge size="sm" color="red" class="ml-1">Suspendido</flux:badge>
                            @endif
                        </flux:table.cell>
                        <flux:table.cell>{{ $user->created_at->format('d/m/Y') }}</flux:table.cell>
                        <flux:table.cell>
                            @if ($user->hasVerifiedEmail())
                                <flux:text size="sm" class="text-zinc-500">
                                    {{ $user->email_verified_at->format('d/m/Y H:i') }}
                                </flux:text>
                            @else
                                <div class="flex flex-wrap gap-2">
                                    <form
                                        method="POST"
                                        action="{{ route('admin.verifications.verify', $user) }}"
                                        onsubmit="return confirm('¿Verificar manualmente el correo de {{ $user->username }}?')"
                                    >
                                        @csrf
                                        <flux:button type="submit" size="xs" variant="primary" icon="check-badge">
                                            Verificar manualmente
                                        </flux:button>
                                    </form>

                                    <form method="POST" action="{{ route('admin.verifications.resend', $user) }}">
                                        @csrf
                                        <flux:button type="submit" size="xs" variant="ghost" icon="paper-airplane">
                                            Reenviar correo
                                        </flux:button>
                                    </form>
                                </div>
                            @endif
                        </flux:table.cell>
                    </flux:table.row>
                @endforeach
            </flux:table.rows>
        </flux:table>

        @if ($users->hasPages())
            <div>
                <flux:pagination :paginator="$users" />
            </div>
        @endif
    @endif
</div>
@endsection
