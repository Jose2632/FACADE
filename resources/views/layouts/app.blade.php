<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <link rel="icon" type="image/png/ico" href="{{ asset('img/FACAD_icon.ico') }}" />
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Facade - @yield('titulo')</title>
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
                @auth
                    <flux:button href="{{ route('posts.create') }}" icon="camera" variant="primary" size="sm">
                        Crear
                    </flux:button>

                    <flux:dropdown align="end">
                        <flux:profile circle
                            :avatar="auth()->user()->imagen ? asset('perfiles/' . auth()->user()->imagen) : null"
                            :name="auth()->user()->username" />

                        <flux:menu>
                            <flux:menu.item href="{{ route('post.index', auth()->user()->username) }}" icon="user">
                                Mi perfil
                            </flux:menu.item>
                            <flux:menu.item href="{{ route('perfil.index') }}" icon="pencil-square">
                                Editar perfil
                            </flux:menu.item>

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

    <main class="mx-auto w-full max-w-7xl flex-1 px-4 py-10 sm:px-6 lg:px-8">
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
