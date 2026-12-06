@props(['message' => null])

@php
    $flashMessage = $message ?? session('mensaje');
@endphp

@if ($flashMessage)
    <flux:callout variant="success" icon="check-circle" class="mb-6" text="{{ $flashMessage }}" />
@endif
