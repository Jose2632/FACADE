<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <link rel="icon" type="image/png/ico" href="{{ asset('img/FACAD_icon.ico') }}" />
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Facade - @yield('titulo')</title>

    @php
        $defaultDescription = 'Facade: comparte y descubre fotografías de la comunidad.';
        $pageTitle = trim($__env->yieldContent('titulo'));
        $shareTitle = trim($__env->yieldContent('og_title')) ?: ($pageTitle !== '' ? 'Facade - '.$pageTitle : 'Facade');
        $shareDescription = trim($__env->yieldContent('descripcion')) ?: $defaultDescription;
        $shareImage = trim($__env->yieldContent('og_image')) ?: asset('img/facade_logo.png');
        $shareType = trim($__env->yieldContent('og_type')) ?: 'website';
        $shareUrl = trim($__env->yieldContent('canonical')) ?: url()->current();
    @endphp

    <meta name="description" content="{{ $shareDescription }}">
    <link rel="canonical" href="{{ $shareUrl }}">
    <meta property="og:site_name" content="Facade">
    <meta property="og:type" content="{{ $shareType }}">
    <meta property="og:title" content="{{ $shareTitle }}">
    <meta property="og:description" content="{{ $shareDescription }}">
    <meta property="og:url" content="{{ $shareUrl }}">
    <meta property="og:image" content="{{ $shareImage }}">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $shareTitle }}">
    <meta name="twitter:description" content="{{ $shareDescription }}">
    <meta name="twitter:image" content="{{ $shareImage }}">
    @stack('meta')

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
    @fluxAppearance
</head>

<body class="flex min-h-screen flex-col bg-zinc-50 dark:bg-zinc-900">
    <header class="sticky top-0 z-40 border-b border-zinc-200 bg-white dark:border-zinc-700 dark:bg-zinc-800">
        <div class="mx-auto flex max-w-7xl items-center justify-between gap-4 px-4 py-3 sm:px-6 lg:px-8">
            <a href="{{ route('home') }}" class="shrink-0">
                <picture>
                    <!-- Escritorio (768px o más) -->
                    <source media="(min-width: 768px)" srcset="{{ asset('img/facade_logo.png') }}">
                    <!-- Teléfono / por defecto -->
                    <img src="{{ asset('img/FACAD_icon.ico') }}" width="200" height="200" alt="Facade"
                        class="h-12 w-auto">
                </picture>
            </a>

            <nav class="flex items-center gap-2">
                <div class="hidden w-56 md:block">
                    <flux:input
                        name="q"
                        :value="request('q')"
                        icon="magnifying-glass"
                        placeholder="Buscar usuarios"
                        size="sm"
                    />
                </div>

                <flux:button href="{{ route('explore') }}" variant="ghost" size="sm" icon="globe-alt">
                    <span class="max-lg:hidden">Explorar</span>
                </flux:button>

                <flux:button href="{{ route('trending') }}" variant="ghost" size="sm" icon="fire">
                    <span class="max-lg:hidden">Tendencias</span>
                </flux:button>

                <flux:button
                    href="{{ route('users.search') }}"
                    variant="ghost"
                    size="sm"
                    icon="magnifying-glass"
                    square
                    class="md:hidden"
                    aria-label="Buscar usuarios"
                />

                @auth
                    @php
                        $unreadNotifications = auth()->user()->unreadNotifications()->latest()->limit(5)->get();
                        $unreadCount = auth()->user()->unreadNotifications()->count();
                    @endphp

                    <div class="relative">
                        <flux:dropdown align="end">
                            <flux:button square variant="ghost" icon="bell" aria-label="Notificaciones" />

                            <flux:menu class="w-80">
                                @forelse ($unreadNotifications as $notification)
                                    <flux:menu.item href="{{ route('notifications.read', $notification->id) }}">
                                        {{ $notification->data['message'] }}
                                    </flux:menu.item>
                                @empty
                                    <div class="px-2 py-1.5 text-sm text-zinc-500">
                                        Sin notificaciones nuevas
                                    </div>
                                @endforelse

                                <flux:menu.separator />

                                <flux:menu.item href="{{ route('notifications.index') }}" icon="inbox">
                                    Ver todas
                                </flux:menu.item>
                            </flux:menu>
                        </flux:dropdown>

                        @if ($unreadCount > 0)
                            <span class="pointer-events-none absolute -right-1 -top-1 flex h-4 min-w-4 items-center justify-center rounded-full bg-red-500 px-1 text-[10px] font-semibold text-white">
                                {{ $unreadCount > 9 ? '9+' : $unreadCount }}
                            </span>
                        @endif
                    </div>

                    <flux:button href="{{ route('posts.create') }}" icon="camera" variant="primary" size="sm">
                        <span class="max-sm:hidden">Crear</span>
                    </flux:button>

                    <flux:dropdown align="end">
                        <flux:profile circle
                            :avatar="auth()->user()->imagen ? asset('perfiles/' . auth()->user()->imagen) : null"
                            :name="auth()->user()->username" />

                        <flux:menu>
                            <flux:menu.item href="{{ route('post.index', auth()->user()->username) }}" icon="user">
                                Mi perfil
                            </flux:menu.item>
                            <flux:menu.item href="{{ route('saved.index') }}" icon="bookmark">
                                Guardados
                            </flux:menu.item>
                            <flux:menu.item href="{{ route('notifications.index') }}" icon="bell">
                                Notificaciones
                            </flux:menu.item>
                            <flux:menu.item href="{{ route('users.search') }}" icon="magnifying-glass">
                                Buscar usuarios
                            </flux:menu.item>
                            <flux:menu.item href="{{ route('trending') }}" icon="fire">
                                Tendencias
                            </flux:menu.item>
                            <flux:menu.item href="{{ route('perfil.index') }}" icon="pencil-square">
                                Editar perfil
                            </flux:menu.item>
                            <flux:menu.item href="{{ route('account.index') }}" icon="shield-check">
                                Cuenta y seguridad
                            </flux:menu.item>

                            @if (auth()->user()->isAdmin())
                                <flux:menu.separator />

                                <flux:menu.item href="{{ route('admin.dashboard') }}" icon="shield-exclamation">
                                    Administración
                                </flux:menu.item>
                            @endif

                            <flux:menu.separator />

                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <flux:menu.item as="button" type="submit" icon="arrow-right-start-on-rectangle"
                                    class="w-full">
                                    Cerrar Sesión
                                </flux:menu.item>
                            </form>
                        </flux:menu>
                    </flux:dropdown>
                @endauth

                @guest
                    <flux:button href="{{ route('login') }}" variant="ghost" size="sm">
                        Login
                    </flux:button>
                    <flux:button href="{{ route('register') }}" variant="primary" size="sm">
                        Crear Cuenta
                    </flux:button>
                @endguest
            </nav>
        </div>
    </header>

    @auth
        @if (! auth()->user()->hasVerifiedEmail() && ! request()->routeIs('verification.notice', 'account.index'))
            <div class="border-b border-amber-200 bg-amber-50 dark:border-amber-700/50 dark:bg-amber-900/20">
                <div class="mx-auto flex max-w-7xl flex-col gap-2 px-4 py-2 text-sm sm:flex-row sm:items-center sm:justify-between sm:px-6 lg:px-8">
                    <span class="text-amber-800 dark:text-amber-200">
                        Verifica tu correo para poder publicar, comentar, dar like y seguir a otras personas.
                    </span>

                    <form method="POST" action="{{ route('verification.send') }}">
                        @csrf
                        <flux:button type="submit" size="sm" variant="primary">
                            Reenviar correo
                        </flux:button>
                    </form>
                </div>
            </div>
        @endif
    @endauth

    <main class="mx-auto w-full max-w-7xl flex-1 px-4 py-10 sm:px-6 lg:px-8">
        <x-flash />

        <flux:heading size="xl" level="1" class="mb-10 text-center">
            @yield('titulo')
        </flux:heading>

        @yield('contenido')
    </main>

    <footer class="border-t border-zinc-200 py-6 text-center dark:border-zinc-700">
        <flux:text size="sm">Facade - Todos los derechos reservados {{ now()->year }}</flux:text>
        <flux:text size="sm" class="text-zinc-400">José Martínez</flux:text>
    </footer>

    @livewireScripts
    @fluxScripts
</body>

</html>
