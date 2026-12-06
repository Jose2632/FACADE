@php
    $links = [
        ['route' => 'admin.dashboard', 'pattern' => 'admin.dashboard', 'icon' => 'chart-bar', 'label' => 'Resumen'],
        ['route' => 'admin.reports.index', 'pattern' => 'admin.reports.*', 'icon' => 'flag', 'label' => 'Reportes'],
        ['route' => 'admin.users.index', 'pattern' => 'admin.users.*', 'icon' => 'users', 'label' => 'Usuarios'],
        ['route' => 'admin.verifications.index', 'pattern' => 'admin.verifications.*', 'icon' => 'envelope', 'label' => 'Verificaciones'],
    ];
@endphp

<nav class="mb-8 flex flex-wrap items-center gap-2 border-b border-zinc-200 pb-4 dark:border-zinc-700">
    @foreach ($links as $link)
        <flux:button
            href="{{ route($link['route']) }}"
            size="sm"
            icon="{{ $link['icon'] }}"
            variant="{{ request()->routeIs($link['pattern']) ? 'primary' : 'ghost' }}"
        >
            {{ $link['label'] }}
        </flux:button>
    @endforeach
</nav>
