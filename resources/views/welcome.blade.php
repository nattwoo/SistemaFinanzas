@extends('layouts.base')

@section('title', 'Bienvenido')

@php
    $features = [
        ['icon' => 'arrow-left-right', 'title' => 'Transacciones', 'text' => 'Registra ingresos y gastos, y filtra por fecha, tipo o categoría.'],
        ['icon' => 'wallet', 'title' => 'Presupuestos', 'text' => 'Pon un límite mensual por categoría y recibe avisos al acercarte.'],
        ['icon' => 'target', 'title' => 'Metas de ahorro', 'text' => 'Sube la foto de lo que quieres y ve abonando hasta lograrlo.'],
        ['icon' => 'bar-chart-3', 'title' => 'Reportes', 'text' => 'Resumen mensual, gastos por categoría y flujo de 12 meses.'],
    ];
@endphp

@section('body')
    <div class="fin-shell relative min-h-svh overflow-hidden bg-[var(--fin-bg)] text-white">
        <x-liquid-filters />
        <div aria-hidden="true" class="fin-blobs pointer-events-none absolute inset-0">
            <div class="absolute -top-32 -left-32 h-96 w-96 rounded-full bg-orange-500/30 blur-[120px]"></div>
            <div class="absolute top-1/3 right-0 h-[28rem] w-[28rem] rounded-full bg-fuchsia-600/20 blur-[140px]"></div>
            <div class="absolute bottom-0 left-1/3 h-80 w-80 rounded-full bg-sky-500/20 blur-[120px]"></div>
        </div>
        <div aria-hidden="true" class="lamp-light-cone fixed"></div>

        <header class="relative z-10 mx-auto flex max-w-5xl items-center justify-between gap-4 px-6 pt-6">
            <span class="flex items-center gap-2.5 font-semibold">
                <span class="on-accent grid size-10 place-items-center rounded-2xl bg-gradient-to-br from-orange-400 to-orange-600 text-white shadow-lg shadow-orange-500/30">
                    <x-icon name="piggy-bank" :size="22" />
                </span>
                <span class="text-lg tracking-tight">{{ config('app.name') }}</span>
            </span>
            <nav class="glass-card flex items-center gap-1 rounded-full p-1">
                <x-theme-toggle />
                @auth
                    <a href="{{ route('dashboard') }}" class="btn-primary on-accent !rounded-full">Ir al dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="rounded-full px-4 py-2 text-sm font-medium text-white/80 transition hover:bg-white/10 hover:text-white">Iniciar sesión</a>
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="btn-primary on-accent !rounded-full">Crear cuenta</a>
                    @endif
                @endauth
            </nav>
        </header>

        <main class="relative z-10 mx-auto max-w-5xl px-6 pt-20 pb-16">
            <div class="fin-rise max-w-2xl">
                <p class="text-sm font-semibold text-orange-300">Finanzas personales</p>
                <h1 class="mt-3 text-4xl font-extrabold tracking-tight sm:text-6xl">Tu dinero, claro como el cristal.</h1>
                <p class="mt-5 text-lg text-white/60">Lleva tus ingresos, gastos, presupuestos y metas de ahorro en un solo lugar, con reportes que se entienden de un vistazo.</p>
                <div class="mt-8 flex flex-wrap gap-3">
                    @auth
                        <a href="{{ route('dashboard') }}" class="btn-primary on-accent">Ir al dashboard <x-icon name="arrow-right" :size="18" /></a>
                    @else
                        <a href="{{ route('register') }}" class="btn-primary on-accent">Empezar gratis <x-icon name="arrow-right" :size="18" /></a>
                        <a href="{{ route('login') }}" class="btn-ghost">Ya tengo cuenta</a>
                    @endauth
                </div>
            </div>

            <div class="mt-16 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($features as $i => $f)
                    <div class="glass-card fin-rise lift rounded-3xl p-5" style="--i: {{ $i + 2 }}">
                        <span class="grid size-11 place-items-center rounded-xl bg-orange-400/15 text-orange-400"><x-icon :name="$f['icon']" /></span>
                        <h2 class="mt-4 font-semibold">{{ $f['title'] }}</h2>
                        <p class="mt-1 text-sm text-white/60">{{ $f['text'] }}</p>
                    </div>
                @endforeach
            </div>
        </main>
    </div>
@endsection
