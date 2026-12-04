{{--
    Tarjeta KPI: al pasar el mouse "flota" 5px.
    change: variación % contra el periodo anterior · good-when: "up" (ingresos) o "down" (gastos)
--}}
@props(['title', 'value', 'icon', 'tone' => 'info', 'change' => null, 'goodWhen' => 'up', 'hint' => null])
@php
    $tones = [
        'income' => 'bg-emerald-400/15 text-emerald-400',
        'expense' => 'bg-rose-400/15 text-rose-400',
        'balance' => 'bg-orange-400/15 text-orange-400',
        'info' => 'bg-sky-400/15 text-sky-300',
    ];
    $hasChange = $change !== null;
    $isGood = $hasChange && ($goodWhen === 'up' ? $change >= 0 : $change <= 0);
@endphp
<div {{ $attributes->class('glass-card lift rounded-2xl p-5') }}>
    <div class="flex items-center justify-between">
        <div class="min-w-0">
            <p class="text-sm text-white/60">{{ $title }}</p>
            <h2 class="money mt-1 truncate text-2xl font-bold text-white">{{ $value }}</h2>
        </div>
        <span class="grid size-11 shrink-0 place-items-center rounded-xl {{ $tones[$tone] }}">
            <x-icon :name="$icon" />
        </span>
    </div>

    @if ($hint)
        <p class="mt-3 text-sm text-white/50">{{ $hint }}</p>
    @endif

    @if ($hasChange)
        <p @class(['mt-3 flex items-center gap-1 text-sm', 'text-emerald-400' => $isGood, 'text-rose-400' => ! $isGood])>
            <x-icon :name="$change >= 0 ? 'arrow-up-right' : 'arrow-down-right'" :size="16" />
            {{ abs($change) }}%<span class="text-white/40">vs mes anterior</span>
        </p>
    @endif
</div>
