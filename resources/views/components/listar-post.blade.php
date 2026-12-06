<div>
    @if ($posts->count() > 0)
        <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
            @foreach ($posts as $post)
                <a
                    href="{{ route('posts.show', ['post' => $post, 'user' => $post->user]) }}"
                    class="group relative block overflow-hidden rounded-xl border border-zinc-200 bg-white dark:border-zinc-700 dark:bg-zinc-800"
                >
                    <img
                        class="aspect-square w-full object-cover transition duration-200 group-hover:opacity-90"
                        src="{{ $post->thumbnail_url }}"
                        alt="Imagen del Post {{ $post->titulo }}"
                        width="600"
                        height="600"
                        loading="lazy"
                        decoding="async"
                    >

                    @if (isset($post->likes_count))
                        <span class="absolute right-2 top-2 inline-flex items-center gap-1 rounded-full bg-black/60 px-2 py-1 text-xs font-medium text-white">
                            <flux:icon.heart variant="micro" class="size-3.5" />
                            {{ $post->likes_count }}
                        </span>
                    @endif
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
