@php
    $iconButton = 'grid size-11 place-items-center rounded-full text-white/60 transition hover:bg-white/10 hover:text-white';
@endphp

<x-liquid-nav :items="$navItems" :orientation="$orientation" />

<span aria-hidden="true" class="mx-2 my-1 h-px bg-white/15 max-md:mx-0.5 max-md:my-2 max-md:h-auto max-md:w-px max-md:self-stretch"></span>

<x-theme-toggle />

<a href="{{ route('profile.edit') }}" title="Configuración" aria-label="Configuración"
   @class([$iconButton, 'press', 'bg-white/10 text-white' => request()->is('settings*')])>
    <x-icon name="settings" />
</a>

<form method="POST" action="{{ route('logout') }}" class="contents">
    @csrf
    <button type="submit" title="Cerrar sesión" aria-label="Cerrar sesión" class="{{ $iconButton }} press hover:!bg-rose-500/20 hover:!text-rose-300">
        <x-icon name="log-out" />
    </button>
</form>
