@extends('layouts.app')

@section('titulo', 'Cuenta y Seguridad')

@section('contenido')
<div class="mx-auto grid max-w-3xl gap-6">
    <flux:card class="p-6">
        <div class="flex flex-wrap items-start justify-between gap-4">
            <div>
                <flux:heading size="lg">Tu cuenta</flux:heading>
                <flux:text class="mt-1">{{ $user->email }}</flux:text>
                <flux:text size="sm" class="text-zinc-500">
                    Miembro desde {{ $user->created_at->format('m/Y') }}
                </flux:text>
            </div>

            @if ($user->hasVerifiedEmail())
                <flux:badge color="green">Correo verificado</flux:badge>
            @else
                <flux:badge color="amber">Correo sin verificar</flux:badge>
            @endif
        </div>

        @unless ($user->hasVerifiedEmail())
            <flux:callout variant="warning" icon="envelope" class="mt-4">
                <flux:callout.text>
                    Verifica tu correo para poder publicar, comentar, dar like y seguir a otras personas.
                </flux:callout.text>
            </flux:callout>

            <form method="POST" action="{{ route('verification.send') }}" class="mt-4">
                @csrf
                <flux:button type="submit" variant="primary" size="sm" icon="paper-airplane">
                    Reenviar verificación
                </flux:button>
            </form>
        @endunless

        <div class="mt-4">
            <flux:button href="{{ route('perfil.index') }}" variant="ghost" icon="pencil-square">
                Editar perfil
            </flux:button>
        </div>
    </flux:card>

    <flux:card class="p-6">
        <flux:heading size="lg">Cambiar contraseña</flux:heading>
        <flux:text size="sm" class="mt-1">
            Por seguridad, al cambiarla se cerrará tu sesión y deberás iniciar sesión de nuevo.
        </flux:text>

        <form method="POST" action="{{ route('account.password.update') }}" class="mt-6 space-y-4">
            @csrf
            @method('PUT')

            <flux:field>
                <flux:label>Contraseña actual</flux:label>
                <flux:input type="password" name="current_password" id="current_password" placeholder="Tu contraseña actual" />
                <flux:error name="current_password" />
            </flux:field>

            <flux:field>
                <flux:label>Nueva contraseña</flux:label>
                <flux:input type="password" name="password" id="password" placeholder="Al menos 8 caracteres" />
                <flux:error name="password" />
            </flux:field>

            <flux:field>
                <flux:label>Confirmar nueva contraseña</flux:label>
                <flux:input type="password" name="password_confirmation" id="password_confirmation" placeholder="Repite la nueva contraseña" />
            </flux:field>

            <flux:button type="submit" variant="primary">
                Actualizar contraseña
            </flux:button>
        </form>
    </flux:card>
</div>
@endsection
