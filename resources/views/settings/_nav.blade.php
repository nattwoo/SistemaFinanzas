{{-- Encabezado y pestañas de Configuración --}}
@php
    $tabs = [
        ['route' => 'profile.edit', 'label' => 'Perfil', 'icon' => 'user'],
        ['route' => 'password.edit', 'label' => 'Contraseña', 'icon' => 'lock'],
        ['route' => 'appearance', 'label' => 'Apariencia', 'icon' => 'palette'],
    ];
@endphp
<h1 class="text-3xl font-bold tracking-tight">Configuración</h1>
<p class="mt-1 text-white/60">Administra tu perfil y tu cuenta.</p>

<nav class="liquid-glass-track mt-6 inline-flex gap-1 rounded-2xl p-1.5" aria-label="Secciones de configuración">
    @foreach ($tabs as $tab)
        @php $active = request()->routeIs($tab['route']); @endphp
        <a href="{{ route($tab['route']) }}" @if ($active) aria-current="page" @endif
           @class([
               'relative flex items-center gap-2 rounded-xl px-4 py-1.5 text-sm font-semibold transition-colors',
               'text-amber-50 drop-shadow-[0_1px_2px_rgba(0,0,0,0.65)]' => $active,
               'text-stone-300/85 hover:text-white' => ! $active,
           ])>
            @if ($active)
                <span aria-hidden="true" class="liquid-glass-pill absolute inset-0 rounded-xl">
                    <span class="liquid-glass-pill-surface absolute inset-0 rounded-xl" style="filter: url(#liquid-glass-refraction)">
                        <span class="absolute inset-0 rounded-xl border border-amber-100/55 shadow-[inset_0_1.5px_2px_rgba(255,255,255,0.75),inset_0_-2px_4px_rgba(217,119,6,0.45)]"></span>
                    </span>
                </span>
            @endif
            <x-icon :name="$tab['icon']" :size="16" :class="$active ? 'relative text-amber-200' : 'relative'" />
            <span class="relative">{{ $tab['label'] }}</span>
        </a>
    @endforeach
</nav>
