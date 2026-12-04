@extends('layouts.base')

{{--
    Layout de las pantallas de finanzas (antes resources/js/layouts/glass-layout.tsx).
    Las páginas definen @section('title') y @section('content').
--}}
@php
    $navItems = [
        ['href' => route('dashboard'), 'pattern' => 'dashboard', 'label' => 'Dashboard', 'icon' => 'layout-dashboard'],
        ['href' => route('transactions.index'), 'pattern' => 'transactions*', 'label' => 'Transacciones', 'icon' => 'arrow-left-right'],
        ['href' => route('budgets.index'), 'pattern' => 'budgets*', 'label' => 'Presupuestos', 'icon' => 'wallet'],
        ['href' => route('goals.index'), 'pattern' => 'goals*', 'label' => 'Metas de ahorro', 'icon' => 'target'],
        ['href' => route('reports'), 'pattern' => 'reports*', 'label' => 'Reportes', 'icon' => 'bar-chart-3'],
    ];
@endphp

@section('body')
    <div class="fin-shell relative min-h-screen overflow-hidden bg-[var(--fin-bg)] text-white">
        <x-liquid-filters />
        <x-budget-toast />

        {{-- Manchas de color: sin algo detrás, el efecto "cristal" no se nota --}}
        <div aria-hidden="true" class="fin-blobs pointer-events-none absolute inset-0">
            <div class="absolute -top-32 -left-32 h-96 w-96 rounded-full bg-orange-500/30 blur-[120px]"></div>
            <div class="absolute top-1/3 right-0 h-[28rem] w-[28rem] rounded-full bg-fuchsia-600/20 blur-[140px]"></div>
            <div class="absolute bottom-0 left-1/3 h-80 w-80 rounded-full bg-sky-500/20 blur-[120px]"></div>
        </div>

        {{-- Haz de luz cálido: solo se enciende en modo oscuro (--lamp-glow) --}}
        <div aria-hidden="true" class="lamp-light-cone fixed"></div>

        {{-- Sidebar flotante tipo píldora (escritorio) --}}
        <nav class="glass-card fixed top-1/2 left-5 z-20 hidden -translate-y-1/2 flex-col gap-2 rounded-full p-2 md:flex">
            @include('partials.nav', ['orientation' => 'vertical'])
        </nav>

        <main class="relative z-10 mx-auto max-w-5xl px-4 pt-8 pb-28 md:pr-8 md:pb-10 md:pl-28">
            @yield('content')
        </main>

        {{-- Barra inferior (móvil) --}}
        <nav class="glass-card fixed inset-x-3 bottom-4 z-20 flex items-center justify-center gap-1.5 rounded-full p-2 md:hidden">
            @include('partials.nav', ['orientation' => 'horizontal'])
        </nav>
    </div>
@endsection
