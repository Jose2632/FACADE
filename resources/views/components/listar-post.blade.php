<div>
    @if ($posts->count() > 0)
        <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
            @foreach ($posts as $post)
                <a
                    href="{{ route('posts.show', ['post' => $post, 'user' => $post->user]) }}"
                    class="group block overflow-hidden rounded-xl border border-zinc-200 bg-white dark:border-zinc-700 dark:bg-zinc-800"
                >
                    <img
                        class="aspect-square w-full object-cover transition duration-200 group-hover:opacity-90"
                        src="{{ asset('uploads/' . $post->imagen) }}"
                        alt="Imagen del Post {{ $post->titulo }}"
                    >
                </a>
            @endforeach
        </div>

        <div class="my-10">
            <x-pagination :paginator="$posts" />
        </div>
    @else
        <flux:callout icon="photo" class="mx-auto max-w-xl">
            <flux:callout.heading>No hay Posts</flux:callout.heading>
            <flux:callout.text>¡Sigue algunas personas para ver contenido interesante!</flux:callout.text>
        </flux:callout>
    @endif
</div>
