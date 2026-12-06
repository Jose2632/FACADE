@extends('errors.layout')

@section('titulo', 'Algo salió mal')

@section('contenido')
<flux:callout icon="exclamation-triangle" class="text-left">
    <flux:callout.heading>Ocurrió un error inesperado</flux:callout.heading>
    <flux:callout.text>
        Estamos trabajando para solucionarlo. Inténtalo de nuevo en unos minutos.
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
