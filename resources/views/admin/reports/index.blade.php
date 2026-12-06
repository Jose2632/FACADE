@extends('layouts.app')

@section('titulo', 'Reportes')

@section('contenido')
<x-admin-nav />

<div class="space-y-6">
    <div class="flex flex-wrap items-center gap-2">
        @foreach (\App\Models\Report::STATUSES as $value => $label)
            <flux:button
                href="{{ route('admin.reports.index', ['status' => $value, 'type' => $type]) }}"
                size="sm"
                variant="{{ $status === $value ? 'primary' : 'ghost' }}"
            >
                {{ $label }}
            </flux:button>
        @endforeach

        <flux:button
            href="{{ route('admin.reports.index', ['status' => 'all', 'type' => $type]) }}"
            size="sm"
            variant="{{ ! array_key_exists($status, \App\Models\Report::STATUSES) ? 'primary' : 'ghost' }}"
        >
            Todos
        </flux:button>
    </div>

    <div class="flex flex-wrap items-center gap-2">
        <flux:text size="sm" class="text-zinc-500">Tipo:</flux:text>

        @foreach (\App\Models\Report::TYPE_LABELS as $value => $label)
            <flux:button
                href="{{ route('admin.reports.index', ['status' => $status, 'type' => $value]) }}"
                size="xs"
                variant="{{ $type === $value ? 'primary' : 'ghost' }}"
            >
                {{ $label }}
            </flux:button>
        @endforeach

        <flux:button
            href="{{ route('admin.reports.index', ['status' => $status, 'type' => 'all']) }}"
            size="xs"
            variant="{{ isset(\App\Models\Report::TYPES[$type]) ? 'ghost' : 'primary' }}"
        >
            Todos
        </flux:button>
    </div>

    @if ($reports->isEmpty())
        <flux:callout icon="check-circle" variant="success">
            <flux:callout.heading>Sin reportes</flux:callout.heading>
            <flux:callout.text>No hay reportes que coincidan con este filtro.</flux:callout.text>
        </flux:callout>
    @else
        <flux:table>
            <flux:table.columns>
                <flux:table.column>Contenido</flux:table.column>
                <flux:table.column>Motivo</flux:table.column>
                <flux:table.column>Reportó</flux:table.column>
                <flux:table.column>Estado</flux:table.column>
                <flux:table.column>Fecha</flux:table.column>
                <flux:table.column></flux:table.column>
            </flux:table.columns>

            <flux:table.rows>
                @foreach ($reports as $report)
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
                        <flux:table.cell>
                            <flux:button href="{{ route('admin.reports.show', $report) }}" size="xs" variant="ghost" icon="eye">
                                Revisar
                            </flux:button>
                        </flux:table.cell>
                    </flux:table.row>
                @endforeach
            </flux:table.rows>
        </flux:table>

        @if ($reports->hasPages())
            <div>
                <flux:pagination :paginator="$reports" />
            </div>
        @endif
    @endif
</div>
@endsection
