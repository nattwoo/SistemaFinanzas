{{-- Portada de una meta: la foto de lo que quieres comprar con el nombre encima. Sin foto, un degradado con un ícono --}}
@props(['name', 'image' => null, 'titleClass' => 'text-2xl'])
<div {{ $attributes->class('keep-dark relative overflow-hidden') }}>
    @if ($image)
        <img src="{{ $image }}" alt="" class="absolute inset-0 size-full object-cover">
    @else
        <div class="absolute inset-0 grid place-items-center bg-gradient-to-br from-orange-500/40 via-fuchsia-600/30 to-sky-500/30">
            <x-icon name="target" :size="64" :stroke-width="1.5" class="text-white/30" />
        </div>
    @endif
    {{-- Degradado para que el título se lea sobre cualquier foto --}}
    <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/10 to-transparent"></div>
    {{ $slot }}
    <h2 class="absolute right-5 bottom-4 left-5 truncate font-extrabold tracking-tight text-white drop-shadow-[0_2px_8px_rgba(0,0,0,0.6)] {{ $titleClass }}">{{ $name ?: 'Tu meta' }}</h2>
</div>
