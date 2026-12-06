@extends('layouts.app')

@section('titulo', 'Usuarios')

@section('contenido')
<x-admin-nav />

@php
    $currentUser = auth()->user();

    $filters = [
        '' => 'Todos',
        'suspended' => 'Suspendidos',
        'unverified' => 'Sin verificar',
        'admin' => 'Administradores',
    ];
@endphp

<div class="space-y-6">
    <div class="flex flex-col gap-3 md:flex-row md:items-center md:justify-between">
        <form method="GET" action="{{ route('admin.users.index') }}" class="flex flex-1 gap-2">
            <input type="hidden" name="status" value="{{ $status }}">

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
                href="{{ route('admin.users.index', array_filter(['q' => $search, 'status' => $value])) }}"
                size="sm"
                variant="{{ $status === $value ? 'primary' : 'ghost' }}"
            >
                {{ $label }}
            </flux:button>
        @endforeach
    </div>

    @if ($users->isEmpty())
        <flux:callout icon="users">
            <flux:callout.text>No se encontraron usuarios con estos filtros.</flux:callout.text>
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
                            <div class="flex flex-wrap gap-1">
                                @if ($user->isAdmin())
                                    <flux:badge size="sm" color="blue">Admin</flux:badge>
                                @endif

                                @if ($user->hasVerifiedEmail())
                                    <flux:badge size="sm" color="green">Verificado</flux:badge>
                                @else
                                    <flux:badge size="sm" color="amber">Sin verificar</flux:badge>
                                @endif

                                @if ($user->isSuspended())
                                    <flux:badge size="sm" color="red">Suspendido</flux:badge>
                                @endif
                            </div>

                            @if ($user->isSuspended() && $user->suspension_reason)
                                <flux:text size="sm" class="mt-1 block text-zinc-500">
                                    {{ $user->suspension_reason }}
                                </flux:text>
                            @endif
                        </flux:table.cell>
                        <flux:table.cell>{{ $user->created_at->format('d/m/Y') }}</flux:table.cell>
                        <flux:table.cell>
                            <div class="flex flex-wrap gap-2">
                                @if (! $user->hasVerifiedEmail())
                                    <flux:button
                                        href="{{ route('admin.verifications.index', ['q' => $user->email]) }}"
                                        size="xs"
                                        variant="ghost"
                                        icon="envelope"
                                    >
                                        Verificar
                                    </flux:button>
                                @endif

                                @if ($user->isSuspended())
                                    <form method="POST" action="{{ route('admin.users.unsuspend', $user) }}">
                                        @csrf
                                        <flux:button type="submit" size="xs" variant="ghost" icon="arrow-path">
                                            Reactivar
                                        </flux:button>
                                    </form>
                                @elseif (! $user->isAdmin() && ! $user->is($currentUser))
                                    <flux:modal.trigger name="suspend-user-{{ $user->id }}">
                                        <flux:button size="xs" variant="danger" icon="no-symbol">
                                            Suspender
                                        </flux:button>
                                    </flux:modal.trigger>
                                @endif
                            </div>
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

        @foreach ($users as $user)
            @if (! $user->isAdmin() && ! $user->is($currentUser))
                <flux:modal name="suspend-user-{{ $user->id }}" class="max-w-md">
                    <form method="POST" action="{{ route('admin.users.suspend', $user) }}" class="space-y-6">
                        @csrf

                        <div>
                            <flux:heading size="lg">Suspender a {{ $user->username }}</flux:heading>
                            <flux:text class="mt-2 text-zinc-500">
                                El usuario no podrá iniciar sesión ni interactuar mientras esté suspendido.
                            </flux:text>
                        </div>

                        <flux:field>
                            <flux:label>Motivo de la suspensión</flux:label>
                            <flux:textarea name="reason" rows="3" required maxlength="255" placeholder="Explica el motivo" />
                            <flux:error name="reason" />
                        </flux:field>

                        <div class="flex justify-end gap-2">
                            <flux:modal.close>
                                <flux:button type="button" variant="ghost">Cancelar</flux:button>
                            </flux:modal.close>

                            <flux:button type="submit" variant="danger">Suspender</flux:button>
                        </div>
                    </form>
                </flux:modal>
            @endif
        @endforeach
    @endif
</div>
@endsection
