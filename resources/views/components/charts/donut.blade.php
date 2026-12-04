{{-- Dona de gastos por categoría, dibujada con SVG en el servidor --}}
@props(['slices'])
@php
    $r = 70;
    $c = 2 * M_PI * $r; // circunferencia
    $gap = count($slices) > 1 ? 3 : 0; // separación entre segmentos
    $total = array_sum(array_column($slices, 'total'));
    $offset = 0;
@endphp
<div class="relative mx-auto size-52">
    <svg viewBox="0 0 200 200" class="size-full -rotate-90" role="img" aria-label="Gastos por categoría">
        {{-- Anillo de fondo --}}
        <circle cx="100" cy="100" r="{{ $r }}" fill="none" stroke="var(--ring-track)" stroke-width="18" />
        @if ($total > 0)
            @foreach ($slices as $i => $s)
                @php
                    $length = $s['total'] / $total * $c;
                    $dash = max($length - $gap, 0);
                @endphp
                <circle class="fin-fade" style="--i: {{ $i }}" cx="100" cy="100" r="{{ $r }}" fill="none" stroke="{{ $s['color'] }}" stroke-width="18"
                        stroke-dasharray="{{ $dash }} {{ $c }}" stroke-dashoffset="{{ -$offset }}" />
                @php $offset += $length; @endphp
            @endforeach
        @endif
    </svg>
    <div class="absolute inset-0 grid place-items-center text-center">
        <div>
            <p class="text-xs text-white/50">Gastos</p>
            <p class="money text-lg font-bold">{{ money($total) }}</p>
        </div>
    </div>
</div>
