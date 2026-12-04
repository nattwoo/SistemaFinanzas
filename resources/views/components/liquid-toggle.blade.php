{{--
    Interruptor con pulgar de cristal líquido.
    <x-liquid-toggle x-model="$store.privacy.on" aria-label="Modo privacidad" />
--}}
@props(['checked' => false, 'accent' => 'amber', 'ariaLabel'])
@php
    $trackOn = [
        'amber' => 'border-amber-200/50 bg-gradient-to-r from-amber-500/50 via-orange-400/45 to-amber-400/55 shadow-[inset_0_2px_8px_rgba(245,158,11,0.45),0_0_20px_rgba(245,158,11,0.28)]',
        'emerald' => 'border-emerald-200/45 bg-gradient-to-r from-emerald-500/45 via-teal-400/40 to-emerald-400/50 shadow-[inset_0_2px_8px_rgba(16,185,129,0.45),0_0_20px_rgba(16,185,129,0.25)]',
    ][$accent];
    $trackOff = 'border-white/20 bg-black/35 shadow-[inset_0_2px_6px_rgba(0,0,0,0.55)] hover:border-white/30';
    $coreOn = ['amber' => 'bg-amber-200 shadow-[0_0_8px_#fde68a]', 'emerald' => 'bg-emerald-300 shadow-[0_0_8px_#6ee7b7]'][$accent];
@endphp
<button type="button" role="switch" aria-label="{{ $ariaLabel }}"
        x-data="liquidToggle(@js((bool) $checked))" x-modelable="checked"
        :aria-checked="checked.toString()"
        x-on:pointerdown="pressed = true" x-on:pointerup="pressed = false" x-on:pointerleave="pressed = false"
        x-on:click="toggle()"
        :class="checked ? @js($trackOn) : @js($trackOff)"
        {{ $attributes->class('relative inline-flex h-8 w-[58px] shrink-0 cursor-pointer items-center rounded-full border p-1 transition-all duration-300 focus:outline-none focus-visible:ring-2 focus-visible:ring-amber-300/70') }}>
    <span aria-hidden="true" class="pointer-events-none absolute inset-x-2 top-[2px] h-[35%] rounded-full bg-gradient-to-b from-white/20 to-transparent"></span>

    <span x-ref="slot" class="liquid-thumb-slot relative flex" :style="`transform: translateX(${checked ? 26 : 0}px)`">
        <span x-ref="thumb" class="liquid-thumb liquid-glass-thumb relative flex size-6 items-center justify-center rounded-full" :class="{ 'is-pressed': pressed }">
            <span aria-hidden="true" class="liquid-glass-thumb-surface pointer-events-none absolute inset-0 rounded-full" style="filter: url(#liquid-droplet-lens)">
                <span class="absolute inset-x-1 top-[2px] h-[45%] rounded-full bg-gradient-to-b from-white/90 to-white/10"></span>
            </span>
            <span class="relative size-2 rounded-full transition-all duration-300" :class="checked ? @js($coreOn) : 'bg-white/25'"></span>
        </span>
    </span>
</button>
