@extends('layouts.app')

@section('titulo', 'Iniciar Sesión en Facade')

@section('contenido')
<div class="mx-auto flex max-w-5xl flex-col items-center gap-10 md:flex-row md:justify-center">
    <div class="w-full md:w-1/2">
        <img src="{{ asset('img/login.svg') }}" alt="Imagen Inicio sesión" class="mx-auto h-auto w-full max-w-md">
    </div>

    <flux:card class="w-full p-6 md:w-1/2 lg:max-w-md">
        <form method="POST" action="{{ route('login') }}" novalidate class="space-y-6">
            @csrf

            @if (session('mensaje'))
                <flux:callout variant="danger" icon="exclamation-triangle" text="{{ session('mensaje') }}" />
            @endif

            <flux:field>
                <flux:label>Email</flux:label>
                <flux:input type="email" name="email" id="email" placeholder="Tu Email" :value="old('email')" />
                <flux:error name="email" />
            </flux:field>

            <flux:field>
                <flux:label>Password</flux:label>
                <flux:input type="password" name="password" id="password" placeholder="Password" />
                <flux:error name="password" />
            </flux:field>

            <flux:checkbox name="remember" label="Mantener mi sesión abierta" />

            <div class="text-right">
                <flux:link href="{{ route('password.request') }}">¿Olvidaste tu contraseña?</flux:link>
            </div>

            <flux:button type="submit" variant="primary" class="w-full">
                Iniciar Sesión
            </flux:button>
        </form>
    </flux:card>
</div>
@endsection
