{{-- Selector "‹ Noviembre 2026 ›" que navega con ?month=YYYY-MM sobre la ruta indicada --}}
@props(['month', 'path'])
@php
    $button = 'grid size-9 place-items-center rounded-full text-white/70 transition hover:bg-white/10 hover:text-white';
@endphp
<div {{ $attributes->class('glass-card flex items-center gap-1 rounded-full p-1') }}>
    <a href="{{ $path }}?month={{ $month['prev'] }}" class="{{ $button }}" aria-label="Mes anterior">
        <x-icon name="chevron-left" :size="18" />
    </a>
    <span class="min-w-40 px-2 text-center text-sm font-semibold">{{ month_long($month['value']) }}</span>
    @if ($month['next'])
        <a href="{{ $path }}?month={{ $month['next'] }}" class="{{ $button }}" aria-label="Mes siguiente">
            <x-icon name="chevron-right" :size="18" />
        </a>
    @else
        <span class="{{ $button }} pointer-events-none opacity-30" aria-hidden="true">
            <x-icon name="chevron-right" :size="18" />
        </span>
    @endif
</div>
