{{-- Anillo de progreso con degradado y punta redondeada (estilo app de ahorro) --}}
@props(['percent', 'size' => 200, 'stroke' => 12])
@php
    $id = 'ring'.uniqid();
    $r = ($size - $stroke) / 2;
    $c = 2 * M_PI * $r;
    $value = min(max($percent, 0), 100);
    // Aun con 0.5 % se dibuja una "gota" visible
    $visible = $value > 0 ? max($value, 1.2) : 0;
@endphp
<div class="relative" style="width: {{ $size }}px; height: {{ $size }}px">
    <svg width="{{ $size }}" height="{{ $size }}" class="-rotate-90" role="img" aria-label="{{ $value }}% completado">
        <defs>
            <linearGradient id="{{ $id }}" x1="0" y1="0" x2="1" y2="1">
                <stop offset="0%" stop-color="#fdba74" />
                <stop offset="55%" stop-color="#f97316" />
                <stop offset="100%" stop-color="#ea580c" />
            </linearGradient>
        </defs>
        <circle cx="{{ $size / 2 }}" cy="{{ $size / 2 }}" r="{{ $r }}" fill="none" stroke="var(--ring-track)" stroke-width="{{ $stroke }}" />
        <circle cx="{{ $size / 2 }}" cy="{{ $size / 2 }}" r="{{ $r }}" fill="none" stroke="url(#{{ $id }})" stroke-width="{{ $stroke }}"
                stroke-linecap="round" stroke-dasharray="{{ $c }}" class="ring-fill"
                style="--c: {{ $c }}; stroke-dashoffset: {{ $c - $visible / 100 * $c }}; filter: drop-shadow(0 0 6px rgba(249,115,22,0.55))" />
    </svg>
    <div class="absolute inset-0 grid place-items-center text-center">{{ $slot }}</div>
</div>
