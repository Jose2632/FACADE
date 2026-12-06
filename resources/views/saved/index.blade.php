@extends('layouts.app')

@section('titulo', 'Publicaciones Guardadas')

@section('contenido')
@if ($posts->count())
    <x-listar-post :posts="$posts" />
@else
    <flux:callout icon="bookmark" class="mx-auto max-w-xl">
        <flux:callout.heading>Aún no guardaste publicaciones</flux:callout.heading>
        <flux:callout.text>Explora y guarda las publicaciones que quieras ver después.</flux:callout.text>
        <flux:button href="{{ route('explore') }}" variant="primary" class="mt-4">
            Explorar
        </flux:button>
    </flux:callout>
@endif
@endsection
