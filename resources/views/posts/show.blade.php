@extends('layouts.app')

@section('titulo', $post->titulo)

@section('descripcion', \Illuminate\Support\Str::limit($post->descripcion, 150))
@section('og_title', $post->titulo)
@section('og_image', asset('uploads/' . $post->imagen))
@section('og_type', 'article')
@section('canonical', route('posts.show', [$post->user->username, $post]))

@push('meta')
    <meta property="article:published_time" content="{{ $post->created_at->toIso8601String() }}">
@endpush

@section('contenido')
<div class="mx-auto grid max-w-5xl gap-8 md:grid-cols-2">
    <div class="space-y-4">
        <img
            class="w-full rounded-xl border border-zinc-200 object-cover dark:border-zinc-700"
            src="{{ asset('uploads/' . $post->imagen) }}"
            alt="Imagen del post {{ $post->titulo }}"
        >

        <div class="flex flex-wrap items-center gap-2">
            @auth
                @if (auth()->user()->hasVerifiedEmail())
                    <livewire:like-post :post="$post" />
                    <livewire:save-post :post="$post" />
                @else
                    <flux:text size="sm" class="text-zinc-500">
                        Verifica tu correo para dar like o guardar esta publicación.
                    </flux:text>
                @endif
            @endauth

            <x-share-post :post="$post" />
            <x-report-button type="post" :model="$post" />
        </div>

        <div class="space-y-2">
            <flux:link href="{{ route('post.index', $post->user->username) }}" class="font-semibold">
                {{ $post->user->username }}
            </flux:link>

            <flux:text size="sm" class="block text-zinc-500">
                {{ $post->created_at->diffForHumans() }} · {{ (int) $post->visitas }} {{ \Illuminate\Support\Str::plural('visita', (int) $post->visitas) }}
            </flux:text>

            <flux:text class="mt-4">{{ $post->descripcion }}</flux:text>
        </div>

        @auth
            @if ($post->user_id === auth()->user()->id)
                <div class="flex flex-wrap gap-2">
                    <flux:button href="{{ route('posts.edit', $post) }}" variant="ghost" icon="pencil-square">
                        Editar Post
                    </flux:button>

                    <form action="{{ route('post.destroy', $post) }}" method="POST">
                        @method('DELETE')
                        @csrf
                        <flux:button type="submit" variant="danger" icon="trash">
                            Eliminar Post
                        </flux:button>
                    </form>
                </div>
            @endif
        @endauth
    </div>

    <div>
        <livewire:comments :post="$post" />
    </div>
</div>
@endsection
