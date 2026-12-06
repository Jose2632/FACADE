<div class="flex items-center gap-2">
    <flux:button
        wire:click="like"
        wire:loading.attr="disabled"
        wire:loading.class="opacity-50"
        wire:target="like"
        variant="ghost"
        square
        icon="heart"
        icon:variant="{{ $isLiked ? 'solid' : 'outline' }}"
        :class="$isLiked ? 'text-red-500' : ''"
        :aria-label="$isLiked ? 'Quitar like' : 'Dar like'"
    />

    <flux:text class="font-semibold">
        {{ $likes }} <span class="font-normal">Likes</span>
    </flux:text>
</div>
