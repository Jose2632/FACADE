@extends('layouts.app')

@section('titulo', 'Editar Publicación')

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
        <form action="{{ route('posts.update', $post) }}" method="POST" novalidate class="space-y-6">
            @csrf
            @method('PUT')

            <flux:field>
                <flux:label>Título</flux:label>
                <flux:input type="text" name="titulo" id="titulo" placeholder="Título del Post" :value="old('titulo', $post->titulo)" />
                <flux:error name="titulo" />
            </flux:field>

            <flux:field>
                <flux:label>Descripción</flux:label>
                <flux:textarea name="descripcion" id="descripcion" placeholder="Descripción del Post">{{ old('descripcion', $post->descripcion) }}</flux:textarea>
                <flux:error name="descripcion" />
            </flux:field>

            <div>
                <input type="hidden" name="imagen" value="{{ old('imagen', $post->imagen) }}">
                <flux:error name="imagen" />
            </div>

            <div class="flex flex-col gap-3 sm:flex-row">
                <flux:button type="submit" variant="primary" class="flex-1">
                    Guardar Cambios
                </flux:button>
                <flux:button href="{{ route('posts.show', [$post->user->username, $post]) }}" variant="ghost" class="flex-1">
                    Cancelar
                </flux:button>
            </div>
        </form>
    </flux:card>
</div>
@endsection
