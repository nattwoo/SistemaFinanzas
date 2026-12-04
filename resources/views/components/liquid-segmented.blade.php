{{--
    Selector segmentado "gota de cristal líquido".

    options: [['value' => 'income', 'label' => 'Ingresos', 'icon' => 'trending-up'], ...]
    name:    si se indica, el valor viaja en un <input type="hidden"> con ese nombre
    x-model: opcional, para enlazarlo con el estado Alpine del padre
--}}
@props(['options', 'value' => '', 'name' => null, 'size' => 'md', 'fullWidth' => false, 'ariaLabel' => null])
@php
    $track = ['sm' => 'gap-1 rounded-2xl p-1', 'md' => 'gap-1 rounded-2xl p-1.5'][$size];
    $button = ['sm' => 'rounded-xl px-3 py-1 text-xs', 'md' => 'rounded-xl px-4 py-1.5 text-sm'][$size];
    $active = 'text-amber-50 drop-shadow-[0_1px_2px_rgba(0,0,0,0.65)]';
    $inactive = 'text-stone-300/85 hover:text-white';
@endphp
<div x-data="segmented(@js((string) $value))" x-modelable="value"
     role="group" @if ($ariaLabel) aria-label="{{ $ariaLabel }}" @endif
     x-on:mousemove="onMove($event)" x-on:mouseleave="glow.on = false"
     {{ $attributes->class(['liquid-glass-track relative items-center select-none', $fullWidth ? 'flex w-full' : 'inline-flex', $track]) }}>

    {{-- Destello que sigue al cursor sobre el riel --}}
    <div aria-hidden="true" class="pointer-events-none absolute inset-0 rounded-[inherit] transition-opacity duration-300" :style="glowStyle" style="opacity: 0"></div>

    {{-- La gota: el contenedor se desliza; la gota de adentro se estira y se aplasta --}}
    <div x-ref="pill" aria-hidden="true" class="liquid-pill-slot pointer-events-none absolute top-0 left-0" :style="pillStyle" style="opacity: 0">
        <div x-ref="drop" class="liquid-pill-drop liquid-glass-pill relative size-full rounded-xl" :class="{ 'is-pressed': pressed !== null && pressed === value }">
            {{-- Solo la superficie lleva el filtro: si la sombra entrara, se refractaría como un halo --}}
            <span class="liquid-glass-pill-surface pointer-events-none absolute inset-0 rounded-xl" style="filter: url(#liquid-glass-refraction)">
                <span class="pointer-events-none absolute inset-0 rounded-xl border border-amber-100/55 shadow-[inset_0_1.5px_2px_rgba(255,255,255,0.75),inset_0_-2px_4px_rgba(217,119,6,0.45)]"></span>
                <span class="pointer-events-none absolute inset-x-1.5 top-[2px] h-[44%] rounded-xl bg-gradient-to-b from-white/45 via-amber-100/15 to-transparent"></span>
            </span>
        </div>
    </div>

    @foreach ($options as $opt)
        @php $v = (string) $opt['value']; @endphp
        <button type="button" data-value="{{ $v }}"
                :aria-pressed="(value === @js($v)).toString()"
                x-on:pointerdown="pressed = @js($v)" x-on:pointerup="pressed = null" x-on:pointerleave="pressed = null"
                x-on:click="select(@js($v))"
                @class(['relative z-10 flex items-center justify-center gap-2 font-semibold transition-colors duration-200', $button, 'min-w-0 flex-1 !px-2' => $fullWidth])
                :class="value === @js($v) ? @js($active) : @js($inactive)">
            @if (! empty($opt['icon']))
                <x-icon :name="$opt['icon']" :size="16" class="relative z-10 transition-transform duration-200" x-bind:class="value === {{ Js::from($v) }} && 'scale-110 text-amber-200'" />
            @endif
            <span class="relative z-10 truncate whitespace-nowrap">{{ $opt['label'] }}</span>
        </button>
    @endforeach

    @if ($name)
        <input type="hidden" name="{{ $name }}" :value="value" value="{{ $value }}">
    @endif
</div>
