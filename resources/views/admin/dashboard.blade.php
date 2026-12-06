@extends('layouts.app')

@section('titulo', 'Panel de administración')

@section('contenido')
<x-admin-nav />

<div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
    <flux:card class="space-y-2">
        <flux:text size="sm" class="text-zinc-500">Reportes pendientes</flux:text>
        <flux:heading size="2xl">{{ $pendingReports }}</flux:heading>
        <flux:link href="{{ route('admin.reports.index') }}">Revisar reportes</flux:link>
    </flux:card>

    <flux:card class="space-y-2">
        <flux:text size="sm" class="text-zinc-500">Reportes totales</flux:text>
        <flux:heading size="2xl">{{ $totalReports }}</flux:heading>
        <flux:text size="sm" class="text-zinc-500">Historial completo</flux:text>
    </flux:card>

    <flux:card class="space-y-2">
        <flux:text size="sm" class="text-zinc-500">Usuarios suspendidos</flux:text>
        <flux:heading size="2xl">{{ $suspendedUsers }}</flux:heading>
        <flux:link href="{{ route('admin.users.index', ['status' => 'suspended']) }}">Gestionar usuarios</flux:link>
    </flux:card>

    <flux:card class="space-y-2">
        <flux:text size="sm" class="text-zinc-500">Correos sin verificar</flux:text>
        <flux:heading size="2xl">{{ $unverifiedUsers }}</flux:heading>
        <flux:link href="{{ route('admin.verifications.index') }}">Verificaciones</flux:link>
    </flux:card>
</div>

<section class="mt-10 space-y-4">
    <div class="flex items-center justify-between gap-4">
        <flux:heading size="lg">Reportes recientes</flux:heading>
        <flux:button href="{{ route('admin.reports.index') }}" size="sm" variant="ghost" icon="arrow-right">
            Ver todos
        </flux:button>
    </div>

    @if ($recentReports->isEmpty())
        <flux:callout icon="check-circle" variant="success">
            <flux:callout.heading>Sin reportes</flux:callout.heading>
            <flux:callout.text>No hay reportes registrados por ahora.</flux:callout.text>
        </flux:callout>
    @else
        <flux:table>
            <flux:table.columns>
                <flux:table.column>Contenido</flux:table.column>
                <flux:table.column>Motivo</flux:table.column>
                <flux:table.column>Reportó</flux:table.column>
                <flux:table.column>Estado</flux:table.column>
                <flux:table.column>Fecha</flux:table.column>
            </flux:table.columns>

            <flux:table.rows>
                @foreach ($recentReports as $report)
                    <flux:table.row :key="$report->id">
                        <flux:table.cell>
                            <flux:link href="{{ route('admin.reports.show', $report) }}">
                                {{ $report->targetLabel() }}
                            </flux:link>
                        </flux:table.cell>
                        <flux:table.cell>{{ $report->reasonLabel() }}</flux:table.cell>
                        <flux:table.cell>{{ $report->reporter?->username }}</flux:table.cell>
                        <flux:table.cell>
                            <flux:badge
                                size="sm"
                                color="{{ $report->status === \App\Models\Report::STATUS_PENDING ? 'amber' : ($report->status === \App\Models\Report::STATUS_ACTIONED ? 'green' : 'zinc') }}"
                            >
                                {{ $report->statusLabel() }}
                            </flux:badge>
                        </flux:table.cell>
                        <flux:table.cell>{{ $report->created_at->diffForHumans() }}</flux:table.cell>
                    </flux:table.row>
                @endforeach
            </flux:table.rows>
        </flux:table>
    @endif
</section>
@endsection
