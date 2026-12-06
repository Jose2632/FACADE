@extends('layouts.app')

@section('titulo', 'Tendencias')

@section('descripcion', 'Descubre las publicaciones con más me gusta en Facade.')

@section('contenido')
<section>
    <flux:text class="mb-8 block text-center text-zinc-500">
        Las publicaciones con más me gusta de la comunidad.
    </flux:text>

    <x-listar-post :posts="$posts" />
</section>
@endsection
