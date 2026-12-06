@extends('layouts.app')

@section('titulo', 'Notificaciones')

@section('contenido')
<div class="mx-auto max-w-2xl space-y-4">
    <div class="flex items-center justify-between gap-4">
        <flux:text class="text-zinc-500">
            {{ $unreadCount }} sin leer
        </flux:text>

        @if ($unreadCount > 0)
            <form action="{{ route('notifications.read-all') }}" method="POST">
                @csrf
                <flux:button type="submit" variant="ghost" size="sm" icon="check">
                    Marcar todas como leídas
                </flux:button>
            </form>
        @endif
    </div>

    @forelse ($notifications as $notification)
        <a
            href="{{ route('notifications.read', $notification->id) }}"
            class="block rounded-xl border p-4 transition hover:bg-zinc-100 dark:hover:bg-zinc-800 {{ $notification->read_at ? 'border-zinc-200 dark:border-zinc-700' : 'border-blue-300 bg-blue-50 dark:border-blue-700 dark:bg-blue-950/30' }}"
        >
            <div class="flex items-start gap-3">
                @php
                    $iconName = match ($notification->data['type'] ?? '') {
                        'follow' => 'user-plus',
                        'like' => 'heart',
                        'comment' => 'chat-bubble-left',
                        default => 'bell',
                    };
                @endphp

                <flux:icon :name="$iconName" class="mt-0.5 size-5 shrink-0 text-zinc-500" />

                <div class="min-w-0">
                    <flux:text class="font-medium">
                        {{ $notification->data['message'] ?? 'Nueva notificación' }}
                    </flux:text>

                    <flux:text size="sm" class="text-zinc-500">
                        {{ $notification->created_at->diffForHumans() }}
                    </flux:text>
                </div>
            </div>
        </a>
    @empty
        <flux:callout icon="bell" class="mx-auto max-w-xl">
            <flux:callout.heading>No tienes notificaciones</flux:callout.heading>
            <flux:callout.text>
                Cuando alguien te siga, le guste o comente tus publicaciones, aparecerá aquí.
            </flux:callout.text>
        </flux:callout>
    @endforelse

    @if ($notifications->hasPages())
        <x-pagination :paginator="$notifications" />
    @endif
</div>
@endsection
