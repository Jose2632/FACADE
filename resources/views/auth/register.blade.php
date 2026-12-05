@extends('layouts.app')

@section('titulo', 'Regístrate en Facade')

@section('contenido')
<div class="mx-auto flex max-w-5xl flex-col items-center gap-10 md:flex-row md:justify-center">
    <div class="w-full md:w-1/2">
        <img src="{{ asset('img/register.svg') }}" alt="Imagen Registro Usuarios" class="mx-auto h-auto w-full max-w-md">
    </div>

    <flux:card class="w-full p-6 md:w-1/2 lg:max-w-md">
        <form action="{{ route('register') }}" method="POST" novalidate class="space-y-6">
            @csrf

            <flux:field>
                <flux:label>Nombre</flux:label>
                <flux:input type="text" name="name" id="name" placeholder="Tu Nombre" :value="old('name')" />
                <flux:error name="name" />
            </flux:field>

            <flux:field>
                <flux:label>Username</flux:label>
                <flux:input type="text" name="username" id="username" placeholder="Tu Nombre de Usuario" :value="old('username')" />
                <flux:error name="username" />
            </flux:field>

            <flux:field>
                <flux:label>Email</flux:label>
                <flux:input type="email" name="email" id="email" placeholder="Tu Email de Registro" :value="old('email')" />
                <flux:error name="email" />
            </flux:field>

            <flux:field>
                <flux:label>Password</flux:label>
                <flux:input type="password" name="password" id="password" placeholder="Password de Registro" />
                <flux:error name="password" />
            </flux:field>

            <flux:field>
                <flux:label>Repetir Password</flux:label>
                <flux:input type="password" name="password_confirmation" id="password_confirmation" placeholder="Repite tu Password" />
            </flux:field>

            <flux:button type="submit" variant="primary" class="w-full">
                Crear Cuenta
            </flux:button>
        </form>
    </flux:card>
</div>
@endsection
