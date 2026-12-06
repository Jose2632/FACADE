@extends('errors.layout')

@section('titulo', 'Acceso denegado')

@section('contenido')
<flux:callout icon="lock-closed" class="text-left">
    <flux:callout.heading>No puedes acceder a esta página</flux:callout.heading>
    <flux:callout.text>
        Tu cuenta no tiene permisos para ver este contenido.
    </flux:callout.text>
</flux:callout>

<div class="mt-6 flex flex-wrap justify-center gap-3">
    <flux:button href="{{ route('home') }}" variant="primary" icon="home">
        Ir al inicio
    </flux:button>
    <flux:button href="{{ route('explore') }}" variant="ghost" icon="globe-alt">
        Explorar
    </flux:button>
</div>
@endsection
