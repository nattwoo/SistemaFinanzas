{{-- Flujo de efectivo mensual: ingresos, gastos y ahorro neto (puede ser negativo) --}}
@props(['data'])
@php
    $W = 640; $H = 240; $padX = 28; $padTop = 20; $padBottom = 28;
    $series = [
        ['key' => 'income', 'label' => 'Ingresos', 'color' => '#34d399', 'dash' => null, 'width' => 3],
        ['key' => 'expense', 'label' => 'Gastos', 'color' => '#fb7185', 'dash' => '6 5', 'width' => 2.4],
        ['key' => 'net', 'label' => 'Ahorro neto', 'color' => '#fb923c', 'dash' => null, 'width' => 2.4],
    ];

    $values = collect($data)->flatMap(fn ($d) => [$d['income'], $d['expense'], $d['net']]);
    $max = max($values->max() ?? 0, 1) * 1.15;
    $min = min($values->min() ?? 0, 0) * 1.15;
    $usable = $H - $padTop - $padBottom;
    $n = count($data);

    $y = fn (float $v) => round($padTop + $usable - ($v - $min) / ($max - $min) * $usable, 2);
    $x = fn (int $i) => round($n === 1 ? $W / 2 : $padX + $i / ($n - 1) * ($W - $padX * 2), 2);

    // Curva suave entre puntos (control a la mitad horizontal)
    $path = function (string $key) use ($data, $x, $y) {
        $pts = array_map(fn ($d, $i) => [$x($i), $y($d[$key])], $data, array_keys($data));
        if (! $pts) return '';
        $d = "M {$pts[0][0]} {$pts[0][1]}";
        for ($i = 0; $i < count($pts) - 1; $i++) {
            $mid = ($pts[$i][0] + $pts[$i + 1][0]) / 2;
            $d .= " C {$mid} {$pts[$i][1]}, {$mid} {$pts[$i + 1][1]}, {$pts[$i + 1][0]} {$pts[$i + 1][1]}";
        }
        return $d;
    };

    $zeroY = $y(0);
    $incomeArea = $n ? $path('income')." L {$x($n - 1)} {$zeroY} L {$x(0)} {$zeroY} Z" : '';
    $slot = ($W - $padX * 2) / max($n, 1);

    // Datos para el tooltip (ya formateados)
    $points = array_map(fn ($d, $i) => [
        'title' => month_long($d['month']),
        'left' => min(max($x($i) / $W * 100, 16), 84),
        'values' => array_map(fn ($s) => ['label' => $s['label'], 'color' => $s['color'], 'value' => money($d[$s['key']])], $series),
    ], $data, array_keys($data));
    $uid = 'lc'.uniqid();
@endphp
<div x-data="lineChart(@js($points))">
    <div class="mb-3 flex flex-wrap gap-4 text-xs">
        @foreach ($series as $s)
            <span class="flex items-center gap-1.5 text-white/70">
                <span class="h-0.5 w-4 rounded-full" style="background-color: {{ $s['color'] }}"></span>{{ $s['label'] }}
            </span>
        @endforeach
    </div>

    <div class="relative aspect-[640/240] w-full select-none">
        <div x-show="active" x-cloak
             x-transition:enter="transition duration-150 ease-out" x-transition:enter-start="opacity-0 translate-y-1.5" x-transition:enter-end="opacity-100 translate-y-0"
             x-transition:leave="transition duration-100" x-transition:leave-end="opacity-0"
             :style="active && `left: ${active.left}%`"
             class="glass-tooltip pointer-events-none absolute top-0 z-20 -translate-x-1/2 rounded-2xl px-3.5 py-2.5 text-xs shadow-xl backdrop-blur-xl">
            <template x-if="active">
                <div>
                    <p class="mb-1 font-semibold text-orange-200" x-text="active.title"></p>
                    <template x-for="v in active.values" :key="v.label">
                        <p class="flex justify-between gap-5">
                            <span class="text-white/50" x-text="v.label"></span>
                            <span class="money font-semibold" :style="`color: ${v.color}`" x-text="v.value"></span>
                        </p>
                    </template>
                </div>
            </template>
        </div>

        <svg viewBox="0 0 {{ $W }} {{ $H }}" class="h-full w-full overflow-visible" x-on:mouseleave="hovered = null">
            <defs>
                <linearGradient id="{{ $uid }}-area" x1="0" y1="0" x2="0" y2="1">
                    <stop offset="0%" stop-color="#34d399" stop-opacity="0.28" />
                    <stop offset="100%" stop-color="#34d399" stop-opacity="0" />
                </linearGradient>
                {{-- La línea punteada se "dibuja" con una máscara (su propio dasharray ya está ocupado) --}}
                <mask id="{{ $uid }}-expense" maskUnits="userSpaceOnUse" x="-10" y="-10" width="{{ $W + 20 }}" height="{{ $H + 20 }}">
                    <path d="{{ $path('expense') }}" fill="none" stroke="#fff" stroke-width="8" pathLength="1" class="chart-draw" style="--i: 1" />
                </mask>
            </defs>

            {{-- Guías horizontales y línea del cero --}}
            @foreach ([0.25, 0.5, 0.75, 1] as $r)
                @php $gy = $y($min + ($max - $min) * $r); @endphp
                <line x1="{{ $padX }}" x2="{{ $W - $padX }}" y1="{{ $gy }}" y2="{{ $gy }}" stroke="var(--chart-grid)" stroke-dasharray="4 4" />
            @endforeach
            @if ($min < 0)
                <line x1="{{ $padX }}" x2="{{ $W - $padX }}" y1="{{ $zeroY }}" y2="{{ $zeroY }}" stroke="var(--chart-axis)" />
            @endif

            <path d="{{ $incomeArea }}" fill="url(#{{ $uid }}-area)" class="fin-fade" />

            @foreach ($series as $i => $s)
                @if ($s['dash'])
                    <path d="{{ $path($s['key']) }}" fill="none" stroke="{{ $s['color'] }}" stroke-width="{{ $s['width'] }}" stroke-dasharray="{{ $s['dash'] }}"
                          stroke-linecap="round" mask="url(#{{ $uid }}-{{ $s['key'] }})" />
                @else
                    <path d="{{ $path($s['key']) }}" fill="none" stroke="{{ $s['color'] }}" stroke-width="{{ $s['width'] }}" stroke-linecap="round"
                          pathLength="1" class="chart-draw" style="--i: {{ $i }}" />
                @endif
            @endforeach

            @foreach ($data as $i => $d)
                <g>
                    <line x-show="hovered === {{ $i }}" x-cloak x1="{{ $x($i) }}" x2="{{ $x($i) }}" y1="{{ $padTop }}" y2="{{ $H - $padBottom }}" stroke="rgba(251,146,60,0.35)" stroke-width="1.5" />
                    @foreach ($series as $s)
                        <circle cx="{{ $x($i) }}" cy="{{ $y($d[$s['key']]) }}" r="3" :r="hovered === {{ $i }} ? 5 : 3" fill="{{ $s['color'] }}"
                                stroke="var(--fin-bg)" stroke-width="1.5" class="transition-all duration-150" />
                    @endforeach
                    <text x="{{ $x($i) }}" y="{{ $H - 6 }}" text-anchor="middle" class="text-[13px] font-medium transition-colors"
                          :class="hovered === {{ $i }} ? 'fill-orange-200' : 'fill-white/40'">{{ month_short($d['month']) }}</text>
                    {{-- Zona invisible para el hover --}}
                    <rect x="{{ $x($i) - $slot / 2 }}" y="0" width="{{ $slot }}" height="{{ $H }}" fill="transparent" class="cursor-pointer"
                          x-on:mouseenter="hovered = {{ $i }}" x-on:click="hovered = {{ $i }}" />
                </g>
            @endforeach
        </svg>
    </div>
</div>
