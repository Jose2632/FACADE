@extends('layouts.app')

@section('titulo', 'Crear nueva Publicación')

@section('contenido')
<div class="mx-auto grid max-w-5xl gap-8 md:grid-cols-2">
    <div class="flex items-center">
        <flux:card class="w-full p-4">
            <form
                action="{{ route('imagenes.store') }}"
                id="dropzone"
                class="dropzone w-full"
                method="POST"
                enctype="multipart/form-data"
            >
                @csrf
            </form>
        </flux:card>
    </div>

    <flux:card class="p-6">
        <form action="{{ route('post.store') }}" method="POST" novalidate class="space-y-6">
            @csrf

            <flux:field>
                <flux:label>Título</flux:label>
                <flux:input type="text" name="titulo" id="titulo" placeholder="Título del Post" :value="old('titulo')" />
                <flux:error name="titulo" />
            </flux:field>

            <flux:field>
                <flux:label>Descripción</flux:label>
                <flux:textarea name="descripcion" id="descripcion" placeholder="Descripción del Post">{{ old('descripcion') }}</flux:textarea>
                <flux:error name="descripcion" />
            </flux:field>

            <div>
                <input type="hidden" name="imagen" value="{{ old('imagen') }}">
                <flux:error name="imagen" />
            </div>

            <flux:button type="submit" variant="primary" class="w-full">
                Crear Post
            </flux:button>
        </form>
    </flux:card>
</div>
@endsection
