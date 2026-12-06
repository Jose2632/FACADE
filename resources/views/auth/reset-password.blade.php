@extends('layouts.app')

@section('titulo', 'Nueva Contraseña')

@section('contenido')
<div class="mx-auto max-w-md">
    <flux:card class="p-6">
        <flux:text class="mb-6">
            Elige una nueva contraseña para tu cuenta. Debe tener al menos 8 caracteres.
        </flux:text>

        <form method="POST" action="{{ route('password.store') }}" class="space-y-6">
            @csrf

            <input type="hidden" name="token" value="{{ $token }}">

            <flux:field>
                <flux:label>Email</flux:label>
                <flux:input type="email" name="email" id="email" placeholder="Tu Email" :value="old('email', $email)" />
                <flux:error name="email" />
            </flux:field>

            <flux:field>
                <flux:label>Nueva contraseña</flux:label>
                <flux:input type="password" name="password" id="password" placeholder="Nueva contraseña" />
                <flux:error name="password" />
            </flux:field>

            <flux:field>
                <flux:label>Confirmar contraseña</flux:label>
                <flux:input type="password" name="password_confirmation" id="password_confirmation" placeholder="Repite la nueva contraseña" />
            </flux:field>

            <flux:button type="submit" variant="primary" class="w-full">
                Cambiar contraseña
            </flux:button>
        </form>

        <div class="mt-6 text-center">
            <flux:link href="{{ route('login') }}">Volver al inicio de sesión</flux:link>
        </div>
    </flux:card>
</div>
@endsection
