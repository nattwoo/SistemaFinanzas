{{-- Pastel de gastos por categoría; al pasar el mouse la rebanada se separa --}}
@props(['slices'])
@php
    $size = 220;
    $r = 100;
    $c = $size / 2;
    $total = array_sum(array_column($slices, 'total'));

    // Punto sobre la circunferencia (0 rad = arriba, sentido horario)
    $point = fn (float $angle) => [round($c + $r * sin($angle), 3), round($c - $r * cos($angle), 3)];

    $arcs = [];
    $angle = 0;
    foreach ($slices as $s) {
        if ($total <= 0) break;
        $start = $angle;
        $angle += $s['total'] / $total * M_PI * 2;
        $mid = ($start + $angle) / 2;

        if ($angle - $start >= M_PI * 2 - 1e-6) {
            // Una sola categoría: círculo completo (un arco de 360° no se puede dibujar)
            $d = "M {$c} ".($c - $r)." A {$r} {$r} 0 1 1 ".($c - 0.01).' '.($c - $r).' Z';
        } else {
            [$x1, $y1] = $point($start);
            [$x2, $y2] = $point($angle);
            $large = $angle - $start > M_PI ? 1 : 0;
            $d = "M {$c} {$c} L {$x1} {$y1} A {$r} {$r} 0 {$large} 1 {$x2} {$y2} Z";
        }

        $arcs[] = $s + [
            'd' => $d,
            'pct' => $s['total'] / $total * 100,
            // La rebanada activa se desplaza hacia afuera en la dirección de su centro
            'dx' => round(sin($mid) * 10, 2),
            'dy' => round(-cos($mid) * 10, 2),
        ];
    }
@endphp

@if ($total <= 0)
    <p class="py-16 text-center text-sm text-white/50">Sin gastos este mes.</p>
@else
    <div x-data="{ active: null, labels: @js(array_map(fn ($a) => $a['name'].' · '.number_format($a['pct'], 1).'%', $arcs)) }" class="flex flex-col gap-6">
        <div class="relative mx-auto">
            <svg viewBox="-12 -12 {{ $size + 24 }} {{ $size + 24 }}" class="size-[220px] overflow-visible" role="img" aria-label="Distribución de gastos por categoría">
                @foreach ($arcs as $i => $a)
                    <g class="pie-slice-in" style="--i: {{ $i }}">
                        <path d="{{ $a['d'] }}" fill="{{ $a['color'] }}" stroke="var(--fin-bg)" stroke-width="2" class="pie-slice cursor-pointer"
                              :style="`opacity: ${active === null || active === {{ $i }} ? 1 : 0.45}; transform: ${active === {{ $i }} ? 'translate({{ $a['dx'] }}px, {{ $a['dy'] }}px)' : 'none'}`"
                              x-on:mouseenter="active = {{ $i }}" x-on:mouseleave="active = null" />
                    </g>
                @endforeach
            </svg>
            <div x-show="active !== null" x-cloak class="pointer-events-none absolute inset-x-0 -bottom-2 text-center text-xs">
                <span class="glass-tooltip rounded-full px-2.5 py-1 font-semibold" x-text="labels[active]"></span>
            </div>
        </div>

        <ul class="space-y-1.5">
            @foreach ($arcs as $i => $a)
                <li x-on:mouseenter="active = {{ $i }}" x-on:mouseleave="active = null"
                    class="flex items-center gap-3 rounded-xl px-2.5 py-1.5 text-sm transition" :class="active === {{ $i }} && 'bg-white/10'">
                    <span class="size-3 shrink-0 rounded-full" style="background-color: {{ $a['color'] }}"></span>
                    <span class="min-w-0 flex-1 truncate text-white/80">{{ $a['name'] }}</span>
                    <span class="w-12 text-right text-white/50 tabular-nums">{{ number_format($a['pct'], 1) }}%</span>
                    <span class="money w-24 text-right font-medium tabular-nums">{{ money($a['total']) }}</span>
                </li>
            @endforeach
        </ul>
    </div>
@endif
