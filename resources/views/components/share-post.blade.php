@props(['post'])

@php
    $shareUrl = route('posts.show', [$post->user->username, $post]);
    $shareTitle = $post->titulo;
@endphp

<div
    x-data="{
        copied: false,
        shareUrl: '',
        shareTitle: '',
        async share() {
            const data = { title: this.shareTitle, url: this.shareUrl };

            if (navigator.share) {
                try {
                    await navigator.share(data);

                    return;
                } catch (error) {
                    if (error.name === 'AbortError') {
                        return;
                    }
                }
            }

            try {
                if (navigator.clipboard && window.isSecureContext) {
                    await navigator.clipboard.writeText(this.shareUrl);
                } else {
                    const input = document.createElement('textarea');
                    input.value = this.shareUrl;
                    input.setAttribute('readonly', '');
                    input.style.position = 'fixed';
                    input.style.opacity = '0';
                    document.body.appendChild(input);
                    input.select();
                    document.execCommand('copy');
                    document.body.removeChild(input);
                }

                this.copied = true;
                setTimeout(() => { this.copied = false; }, 2000);
            } catch (error) {
                console.error('No se pudo compartir el enlace', error);
            }
        }
    }"
    x-init="shareUrl = $el.dataset.shareUrl; shareTitle = $el.dataset.shareTitle"
    data-share-url="{{ $shareUrl }}"
    data-share-title="{{ $shareTitle }}"
>
    <flux:button
        type="button"
        variant="ghost"
        size="sm"
        icon="share"
        x-on:click="share()"
        x-bind:aria-label="copied ? 'Enlace copiado' : 'Compartir publicación'"
    >
        <span x-text="copied ? '¡Enlace copiado!' : 'Compartir'"></span>
    </flux:button>
</div>
