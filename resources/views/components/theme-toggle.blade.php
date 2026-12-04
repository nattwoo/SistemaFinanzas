{{-- Botón sol/luna. El cambio de tema se revela como una onda circular que nace en el botón --}}
<button type="button" x-data="themeToggle" x-on:click="toggle()"
        :title="dark ? 'Cambiar a modo claro' : 'Cambiar a modo oscuro'" :aria-label="dark ? 'Cambiar a modo claro' : 'Cambiar a modo oscuro'"
        title="Cambiar tema" aria-label="Cambiar tema"
        {{ $attributes->class('press grid size-11 place-items-center rounded-full text-white/60 transition-colors hover:bg-white/10 hover:text-white') }}>
    {{-- Micro-rotación: el contenedor gira media vuelta en cada cambio; la luna va contra-rotada --}}
    <span class="grid place-items-center transition-transform duration-400 ease-out" :style="`transform: rotate(${dark ? 180 : 0}deg)`">
        <x-icon name="moon" x-show="dark" x-cloak style="transform: rotate(180deg)" />
        <x-icon name="sun" x-show="!dark" x-cloak />
    </span>
</button>
