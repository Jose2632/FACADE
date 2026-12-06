@extends('layouts.app')

@section('titulo', 'Recuperar Contraseña')

@section('contenido')
<div class="mx-auto max-w-md">
    <flux:card class="p-6">
        <flux:text class="mb-6">
            Escribe el correo con el que te registraste y te enviaremos un enlace para crear una nueva contraseña.
        </flux:text>

        <form method="POST" action="{{ route('password.email') }}" class="space-y-6">
            @csrf

            <flux:field>
                <flux:label>Email</flux:label>
                <flux:input type="email" name="email" id="email" placeholder="Tu Email" :value="old('email')" />
                <flux:error name="email" />
            </flux:field>

            <flux:button type="submit" variant="primary" class="w-full">
                Enviar enlace
            </flux:button>
        </form>

        <div class="mt-6 text-center">
            <flux:link href="{{ route('login') }}">Volver al inicio de sesión</flux:link>
        </div>
    </flux:card>
</div>
@endsection
