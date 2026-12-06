@extends('errors.layout')

@section('titulo', 'Página no encontrada')

@section('contenido')
<flux:callout icon="magnifying-glass" class="text-left">
    <flux:callout.heading>No encontramos esta página</flux:callout.heading>
    <flux:callout.text>
        Puede que el enlace esté roto o que el contenido ya no exista.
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
