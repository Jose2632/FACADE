<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Facade - @yield('titulo', 'Error')</title>
    @vite(['resources/css/app.css'])
    @fluxAppearance
</head>

<body class="flex min-h-screen flex-col items-center justify-center bg-zinc-50 px-4 py-10 dark:bg-zinc-900">
    <a href="{{ route('home') }}" class="mb-8">
        <img src="{{ asset('img/facade_logo.png') }}" alt="Facade" class="h-12 w-auto">
    </a>

    <main class="w-full max-w-xl text-center">
        <flux:heading size="xl" level="1" class="mb-6">
            @yield('titulo', 'Error')
        </flux:heading>

        @yield('contenido')
    </main>

    <footer class="mt-10 text-sm text-zinc-500">
        Facade - Todos los derechos reservados {{ now()->year }}
    </footer>
</body>

</html>
