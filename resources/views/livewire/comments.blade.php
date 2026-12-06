<div class="space-y-6">
    <flux:card class="p-5">
        <flux:heading size="lg" class="mb-4 text-center">
            Agregar un Nuevo Comentario
        </flux:heading>

        @auth
            @if (auth()->user()->hasVerifiedEmail())
                @if (session('mensaje'))
                    <flux:callout variant="success" icon="check-circle" text="{{ session('mensaje') }}" class="mb-4" />
                @endif

                <form wire:submit="store" class="space-y-4">
                    <flux:field>
                        <flux:label>Añade un Comentario</flux:label>
                        <flux:textarea wire:model="comentario" id="comentario" placeholder="Agrega un Comentario" />
                        <flux:error name="comentario" />
                    </flux:field>

                    <flux:button
                        type="submit"
                        variant="primary"
                        class="w-full"
                        wire:loading.attr="disabled"
                        wire:target="store"
                    >
                        <span wire:loading.remove wire:target="store">Comentar</span>
                        <span wire:loading wire:target="store">Enviando...</span>
                    </flux:button>
                </form>
            @else
                <flux:callout variant="warning" icon="envelope">
                    <flux:callout.text>
                        Verifica tu correo para comentar.
                        <flux:link href="{{ route('verification.notice') }}">Verificar ahora</flux:link>
                    </flux:callout.text>
                </flux:callout>
            @endif
        @endauth
    </flux:card>

    <flux:card class="max-h-96 overflow-y-auto">
        @if ($comentarios->count())
            @foreach ($comentarios as $comentario)
                <div class="border-b border-zinc-200 p-4 last:border-0 dark:border-zinc-700" wire:key="comentario-{{ $comentario->id }}">
                    <div class="flex items-start justify-between gap-3">
                        <div class="min-w-0">
                            <flux:link href="{{ route('post.index', $comentario->user) }}" class="font-semibold">
                                {{ $comentario->user->username }}
                            </flux:link>

                            <flux:text class="mt-1">{{ $comentario->comentario }}</flux:text>

                            <flux:text size="sm" class="text-zinc-500">
                                {{ $comentario->created_at->diffForHumans() }}
                            </flux:text>
                        </div>

                        <x-report-button type="comment" :model="$comentario" />

                        @can('delete', $comentario)
                            <flux:button
                                wire:click="delete({{ $comentario->id }})"
                                wire:confirm="¿Eliminar este comentario?"
                                wire:loading.attr="disabled"
                                wire:loading.class="opacity-50"
                                wire:target="delete"
                                variant="ghost"
                                size="sm"
                                icon="trash"
                                square
                                aria-label="Eliminar comentario"
                            />
                        @endcan
                    </div>
                </div>
            @endforeach

            @if ($comentarios->hasPages())
                <div class="p-4">
                    <flux:pagination :paginator="$comentarios" />
                </div>
            @endif
        @else
            <flux:text class="p-10 text-center">No Hay Comentarios Aún</flux:text>
        @endif
    </flux:card>
</div>
