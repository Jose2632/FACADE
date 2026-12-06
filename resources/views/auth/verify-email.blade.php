@extends('layouts.app')

@section('titulo', 'Verifica tu Correo')

@section('contenido')
<div class="mx-auto max-w-xl">
    <flux:card class="p-6">
        <flux:callout icon="envelope" class="text-left">
            <flux:callout.heading>Confirma tu dirección de correo</flux:callout.heading>
            <flux:callout.text>
                Te enviamos un enlace de verificación a {{ auth()->user()->email }}. Ábrelo para poder publicar,
                comentar, dar like y seguir a otras personas.
            </flux:callout.text>
        </flux:callout>

        <div class="mt-6 flex flex-wrap items-center justify-center gap-3">
            <form method="POST" action="{{ route('verification.send') }}">
                @csrf
                <flux:button type="submit" variant="primary" icon="paper-airplane">
                    Reenviar correo
                </flux:button>
            </form>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <flux:button type="submit" variant="ghost" icon="arrow-right-start-on-rectangle">
                    Cerrar sesión
                </flux:button>
            </form>
        </div>
    </flux:card>
</div>
@endsection
