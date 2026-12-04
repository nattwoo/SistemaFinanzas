{{--
    Íconos del menú con una burbuja de cristal líquido que viaja hasta la página activa.
    items: [['href', 'pattern', 'label', 'icon'], ...] · orientation: vertical | horizontal
--}}
@props(['items', 'orientation' => 'vertical'])
<div x-data="liquidNav(@js($orientation))" @class(['relative flex gap-2 max-md:gap-1.5', $orientation === 'vertical' ? 'flex-col' : 'flex-row'])>
    <div x-ref="bubble" hidden aria-hidden="true" class="liquid-nav-bubble pointer-events-none absolute top-0 left-0">
        <div class="liquid-glass-bubble relative size-full rounded-full">
            <span class="liquid-glass-bubble-surface absolute inset-0 rounded-full" style="filter: url(#liquid-glass-refraction)">
                <span class="absolute inset-0 rounded-full border border-orange-100/50 shadow-[inset_0_1.5px_2px_rgba(255,255,255,0.7),inset_0_-2px_5px_rgba(154,52,18,0.55)]"></span>
                <span class="absolute inset-x-2 top-[3px] h-[42%] rounded-full bg-gradient-to-b from-white/55 via-orange-100/15 to-transparent"></span>
            </span>
        </div>
    </div>

    @foreach ($items as $item)
        @php $active = request()->is($item['pattern']); @endphp
        <div @class(['relative z-10', 'press' => ! $active]) @if ($active) data-active @endif>
            <a href="{{ $item['href'] }}" title="{{ $item['label'] }}" aria-label="{{ $item['label'] }}" @if ($active) aria-current="page" @endif
               @class([
                   'grid size-11 place-items-center rounded-full transition-colors',
                   'on-accent text-white drop-shadow-[0_1px_2px_rgba(0,0,0,0.5)]' => $active,
                   'text-white/60 hover:bg-white/10 hover:text-white' => ! $active,
               ])>
                <x-icon :name="$item['icon']" />
            </a>
        </div>
    @endforeach
</div>
