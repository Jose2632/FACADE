<div>
    <flux:button
        wire:click="toggle"
        wire:loading.attr="disabled"
        wire:loading.class="opacity-50"
        wire:target="toggle"
        variant="ghost"
        size="sm"
        icon="bookmark"
        icon:variant="{{ $isSaved ? 'solid' : 'outline' }}"
        :class="$isSaved ? 'text-amber-500' : ''"
        :aria-label="$isSaved ? 'Quitar de guardados' : 'Guardar publicación'"
    >
        {{ $isSaved ? 'Guardado' : 'Guardar' }}
    </flux:button>
</div>
