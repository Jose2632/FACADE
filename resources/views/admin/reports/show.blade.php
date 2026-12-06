@extends('layouts.app')

@section('titulo', 'Reporte #'.$report->id)

@section('contenido')
<x-admin-nav />

@php
    $target = $report->reportable;
    $author = $report->author();
@endphp

<div class="grid gap-6 lg:grid-cols-3">
    <div class="space-y-6 lg:col-span-2">
        <flux:card class="space-y-4">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <flux:heading size="lg">Contenido reportado</flux:heading>

                <flux:badge
                    color="{{ $report->status === \App\Models\Report::STATUS_PENDING ? 'amber' : ($report->status === \App\Models\Report::STATUS_ACTIONED ? 'green' : 'zinc') }}"
                >
                    {{ $report->statusLabel() }}
                </flux:badge>
            </div>

            @if ($target === null)
                <flux:callout variant="warning" icon="exclamation-triangle">
                    <flux:callout.text>El contenido reportado ya no existe o fue eliminado.</flux:callout.text>
                </flux:callout>
            @elseif ($target instanceof \App\Models\Post)
                <div class="space-y-3">
                    <img
                        class="w-full max-w-md rounded-xl border border-zinc-200 object-cover dark:border-zinc-700"
                        src="{{ asset('uploads/' . $target->imagen) }}"
                        alt="Imagen del post {{ $target->titulo }}"
                    >

                    <flux:heading size="md">{{ $target->titulo }}</flux:heading>
                    <flux:text>{{ $target->descripcion }}</flux:text>
                    <flux:text size="sm" class="text-zinc-500">
                        Publicado por {{ $target->user?->username }} · {{ $target->created_at->diffForHumans() }}
                    </flux:text>
                    <flux:link href="{{ route('posts.show', [$target->user->username, $target]) }}">
                        Ver publicación
                    </flux:link>
                </div>
            @elseif ($target instanceof \App\Models\Comentario)
                <div class="space-y-3">
                    <flux:card class="bg-zinc-50 dark:bg-zinc-800">
                        <flux:text>{{ $target->comentario }}</flux:text>
                    </flux:card>
                    <flux:text size="sm" class="text-zinc-500">
                        Comentario de {{ $target->user?->username }} · {{ $target->created_at->diffForHumans() }}
                    </flux:text>
                    <flux:link href="{{ route('posts.show', [$target->post->user->username, $target->post]) }}">
                        Ver comentario en la publicación
                    </flux:link>
                </div>
            @elseif ($target instanceof \App\Models\User)
                <div class="flex items-center gap-4">
                    <flux:avatar
                        circle
                        size="lg"
                        :src="$target->imagen ? asset('perfiles/' . $target->imagen) : null"
                        :name="$target->username"
                    />
                    <div>
                        <flux:heading size="md">{{ $target->username }}</flux:heading>
                        <flux:text size="sm" class="text-zinc-500">{{ $target->email }}</flux:text>
                    </div>
                </div>
                <flux:link href="{{ route('post.index', $target) }}">Ver perfil público</flux:link>
            @endif
        </flux:card>

        @if ($author !== null)
            <flux:card class="space-y-4">
                <flux:heading size="lg">Autor del contenido</flux:heading>

                <div class="flex flex-wrap items-center justify-between gap-4">
                    <div class="flex items-center gap-3">
                        <flux:avatar
                            circle
                            :src="$author->imagen ? asset('perfiles/' . $author->imagen) : null"
                            :name="$author->username"
                        />
                        <div>
                            <flux:link href="{{ route('post.index', $author) }}" class="font-semibold">
                                {{ $author->username }}
                            </flux:link>
                            <flux:text size="sm" class="block text-zinc-500">
                                {{ $author->email }}
                            </flux:text>
                        </div>
                    </div>

                    @if ($author->isSuspended())
                        <flux:badge color="red">Suspendido</flux:badge>
                    @endif
                </div>

                @if ($author->isSuspended())
                    <flux:text size="sm" class="text-zinc-500">
                        Motivo: {{ $author->suspension_reason ?: 'Sin motivo registrado' }}
                    </flux:text>
                @endif
            </flux:card>
        @endif
    </div>

    <div class="space-y-6">
        <flux:card class="space-y-3">
            <flux:heading size="lg">Detalle del reporte</flux:heading>

            <div class="space-y-2">
                <flux:text size="sm" class="text-zinc-500">Motivo</flux:text>
                <flux:text class="font-medium">{{ $report->reasonLabel() }}</flux:text>

                <flux:text size="sm" class="text-zinc-500">Reportó</flux:text>
                <flux:text>{{ $report->reporter?->username ?? 'Usuario eliminado' }}</flux:text>

                <flux:text size="sm" class="text-zinc-500">Fecha</flux:text>
                <flux:text>{{ $report->created_at->format('d/m/Y H:i') }}</flux:text>

                @if ($report->details)
                    <flux:text size="sm" class="text-zinc-500">Detalle</flux:text>
                    <flux:text>{{ $report->details }}</flux:text>
                @endif
            </div>
        </flux:card>

        @if ($report->reviewed_at)
            <flux:card class="space-y-2">
                <flux:heading size="lg">Revisión</flux:heading>
                <flux:text size="sm" class="text-zinc-500">
                    Revisado por {{ $report->reviewer?->username ?? 'administrador' }}
                    el {{ $report->reviewed_at->format('d/m/Y H:i') }}
                </flux:text>
                @if ($report->resolution_note)
                    <flux:text>{{ $report->resolution_note }}</flux:text>
                @endif
            </flux:card>
        @endif

        @if ($report->isPending())
            <flux:card class="space-y-4">
                <flux:heading size="lg">Acciones</flux:heading>

                <form method="POST" action="{{ route('admin.reports.dismiss', $report) }}">
                    @csrf
                    <flux:button type="submit" variant="ghost" icon="x-mark" class="w-full">
                        Descartar reporte
                    </flux:button>
                </form>

                @if ($target instanceof \App\Models\Post || $target instanceof \App\Models\Comentario)
                    <form
                        method="POST"
                        action="{{ route('admin.reports.destroy-content', $report) }}"
                        onsubmit="return confirm('¿Eliminar este contenido? Esta acción no se puede deshacer.')"
                    >
                        @csrf
                        <flux:button type="submit" variant="danger" icon="trash" class="w-full">
                            Eliminar contenido
                        </flux:button>
                    </form>
                @endif

                @if ($author !== null && ! $author->is(auth()->user()) && ! $author->isAdmin() && ! $author->isSuspended())
                    <form method="POST" action="{{ route('admin.reports.suspend-author', $report) }}" class="space-y-3">
                        @csrf

                        <flux:field>
                            <flux:label>Motivo de la suspensión</flux:label>
                            <flux:textarea name="reason" rows="2" required maxlength="255" placeholder="Explica el motivo" />
                            <flux:error name="reason" />
                        </flux:field>

                        <flux:button type="submit" variant="danger" icon="no-symbol" class="w-full">
                            Suspender al autor
                        </flux:button>
                    </form>
                @endif
            </flux:card>
        @endif
    </div>
</div>
@endsection
