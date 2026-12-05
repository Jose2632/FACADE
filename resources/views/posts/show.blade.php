@extends('layouts.app')

@section('titulo', $post->titulo)

@section('contenido')
<div class="mx-auto grid max-w-5xl gap-8 md:grid-cols-2">
    <div class="space-y-4">
        <img
            class="w-full rounded-xl border border-zinc-200 object-cover dark:border-zinc-700"
            src="{{ asset('uploads/' . $post->imagen) }}"
            alt="Imagen del post {{ $post->titulo }}"
        >

        <div class="flex items-center gap-4">
            @auth
                <livewire:like-post :post="$post" />
            @endauth
        </div>

        <div class="space-y-2">
            <flux:link href="{{ route('post.index', $post->user->username) }}" class="font-semibold">
                {{ $post->user->username }}
            </flux:link>

            <flux:text size="sm" class="block text-zinc-500">
                {{ $post->created_at->diffForHumans() }}
            </flux:text>

            <flux:text class="mt-4">{{ $post->descripcion }}</flux:text>
        </div>

        @auth
            @if ($post->user_id === auth()->user()->id)
                <form action="{{ route('post.destroy', $post) }}" method="POST">
                    @method('DELETE')
                    @csrf
                    <flux:button type="submit" variant="danger" icon="trash">
                        Eliminar Post
                    </flux:button>
                </form>
            @endif
        @endauth
    </div>

    <div>
        <livewire:comments :post="$post" />
    </div>
</div>
@endsection
