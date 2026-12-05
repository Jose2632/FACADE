@extends('layouts.app')

@section('titulo', 'Editar Perfil: ' . auth()->user()->username)

@section('contenido')
<flux:card class="mx-auto max-w-xl p-6">
    <form action="{{ route('perfil.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf

        <flux:field>
            <flux:label>Username</flux:label>
            <flux:input type="text" name="username" id="username" placeholder="Tu Nombre de Usuario" :value="auth()->user()->username" />
            <flux:error name="username" />
        </flux:field>

        <flux:field>
            <flux:label>Imagen Perfil</flux:label>
            <flux:input type="file" name="imagen" id="imagen" accept=".jpg, .jpeg, .png" />
            <flux:error name="imagen" />
        </flux:field>

        <flux:button type="submit" variant="primary" class="w-full">
            Guardar Cambios
        </flux:button>
    </form>
</flux:card>
@endsection
