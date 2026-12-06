@extends('errors.layout')

@section('titulo', 'Sesión expirada')

@section('contenido')
<flux:callout icon="clock" class="text-left">
    <flux:callout.heading>Tu sesión expiró</flux:callout.heading>
    <flux:callout.text>
        Por seguridad, la página dejó de ser válida. Recarga e inténtalo de nuevo.
    </flux:callout.text>
</flux:callout>

<div class="mt-6 flex flex-wrap justify-center gap-3">
    <flux:button href="{{ route('home') }}" variant="primary" icon="arrow-path">
        Volver al inicio
    </flux:button>
    <flux:button href="{{ route('explore') }}" variant="ghost" icon="globe-alt">
        Explorar
    </flux:button>
</div>
@endsection
