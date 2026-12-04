@extends('layouts.base')

{{-- Layout de las pantallas de acceso: tarjeta de cristal centrada. Las páginas definen heading, description y content --}}
@section('body')
    <div class="fin-shell relative grid min-h-svh place-items-center overflow-hidden bg-[var(--fin-bg)] p-6 text-white">
        <div aria-hidden="true" class="fin-blobs pointer-events-none absolute inset-0">
            <div class="absolute -top-32 -left-32 h-96 w-96 rounded-full bg-orange-500/30 blur-[120px]"></div>
            <div class="absolute top-1/3 right-0 h-[28rem] w-[28rem] rounded-full bg-fuchsia-600/20 blur-[140px]"></div>
            <div class="absolute bottom-0 left-1/3 h-80 w-80 rounded-full bg-sky-500/20 blur-[120px]"></div>
        </div>
        <div aria-hidden="true" class="lamp-light-cone fixed"></div>

        <div class="glass-card fixed top-4 right-4 z-20 rounded-full p-1">
            <x-theme-toggle />
        </div>

        <div class="relative z-10 w-full max-w-sm">
            <a href="{{ route('home') }}" class="mx-auto mb-6 flex w-fit items-center gap-2.5 font-semibold">
                <span class="on-accent grid size-10 place-items-center rounded-2xl bg-gradient-to-br from-orange-400 to-orange-600 text-white shadow-lg shadow-orange-500/30">
                    <x-icon name="piggy-bank" :size="22" />
                </span>
                <span class="text-lg tracking-tight">{{ config('app.name') }}</span>
            </a>

            <x-glass-card class="fin-rise rounded-3xl p-6 sm:p-8">
                <div class="mb-6 space-y-1.5 text-center">
                    <h1 class="text-xl font-semibold">@yield('heading')</h1>
                    <p class="text-sm text-white/60">@yield('description')</p>
                </div>

                @if (session('status') && ! in_array(session('status'), ['verification-link-sent']))
                    <div class="mb-5 rounded-xl border border-emerald-400/25 bg-emerald-500/10 px-3 py-2 text-center text-sm text-emerald-300">{{ session('status') }}</div>
                @endif

                @yield('content')
            </x-glass-card>
        </div>
    </div>
@endsection
