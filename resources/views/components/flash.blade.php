@props(['message' => null])

@php
    $errorMessage = session('error');
    $flashMessage = $message ?? session('mensaje');
@endphp

@if ($errorMessage)
    <flux:callout variant="danger" icon="exclamation-triangle" class="mb-6" text="{{ $errorMessage }}" />
@elseif ($flashMessage)
    <flux:callout variant="success" icon="check-circle" class="mb-6" text="{{ $flashMessage }}" />
@endif
