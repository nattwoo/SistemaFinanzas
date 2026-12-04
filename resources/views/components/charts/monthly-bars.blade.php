{{-- Barras de ingresos vs gastos por mes; el mes seleccionado se resalta --}}
@props(['data', 'selected'])
@php
    $max = max(1, ...array_merge(array_column($data, 'income'), array_column($data, 'expense')));
    $series = [['key' => 'income', 'label' => 'Ingresos', 'color' => 'bg-emerald-400'], ['key' => 'expense', 'label' => 'Gastos', 'color' => 'bg-rose-400']];
@endphp
<div class="flex h-52 items-stretch gap-3">
    @foreach ($data as $d)
        @php $active = $d['month'] === $selected; @endphp
        <div class="flex min-w-0 flex-1 flex-col">
            <div class="flex flex-1 items-end justify-center gap-1.5">
                @foreach ($series as $s)
                    @php $value = $d[$s['key']]; @endphp
                    <div title="{{ $s['label'] }} de {{ month_long($d['month']) }}: {{ money($value) }}"
                         @class(['grow-h w-full max-w-5 rounded-t-lg', $s['color'], $active ? 'opacity-100' : 'opacity-40'])
                         style="height: {{ $value / $max * 100 }}%; min-height: {{ $value > 0 ? 4 : 0 }}px"></div>
                @endforeach
            </div>
            <span @class(['mt-2 text-center text-xs', 'font-semibold text-white' => $active, 'text-white/50' => ! $active])>{{ month_short($d['month']) }}</span>
        </div>
    @endforeach
</div>
