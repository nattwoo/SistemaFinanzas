{{-- Ícono de Lucide: <x-icon name="plus" :size="18" />. Los trazos están en resources/icons/lucide.php --}}
@props(['name', 'size' => 20, 'strokeWidth' => 2])
@php
    $icons = once(fn () => require resource_path('icons/lucide.php'));
@endphp
<svg xmlns="http://www.w3.org/2000/svg" width="{{ $size }}" height="{{ $size }}" viewBox="0 0 24 24" fill="none"
     stroke="currentColor" stroke-width="{{ $strokeWidth }}" stroke-linecap="round" stroke-linejoin="round"
     {{ $attributes->merge(['aria-hidden' => 'true', 'class' => 'shrink-0']) }}>{!! $icons[$name] ?? '' !!}</svg>
