@extends('layouts.glass')

@section('title', 'Metas de ahorro')

@php
    $overall = $totals['target'] > 0 ? min($totals['saved'] / $totals['target'] * 100, 100) : 0;
@endphp

@section('content')
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <h1 class="text-3xl font-bold tracking-tight">Metas de ahorro</h1>
            <p class="mt-1 text-white/60">
                @if (count($goals) > 0)
                    Llevas <span class="money font-semibold text-white">{{ money($totals['saved']) }}</span> de
                    <span class="money">{{ money($totals['target']) }}</span> ({{ number_format($overall, 1) }}%).
                @else
                    Define qué quieres lograr y ve abonando poco a poco.
                @endif
            </p>
        </div>
        <a href="{{ route('goals.create') }}" class="btn-primary on-accent">
            <x-icon name="plus" :size="18" /> Nueva meta
        </a>
    </div>

    @if (count($goals) === 0)
        <a href="{{ route('goals.create') }}"
           class="glass-card mt-8 grid place-items-center rounded-3xl border-2 border-dashed border-white/15 p-12 text-center transition hover:border-orange-400/50">
            <span class="grid size-14 place-items-center rounded-2xl bg-orange-500/15 text-orange-300"><x-icon name="target" :size="26" /></span>
            <p class="mt-3 font-semibold">Crea tu primera meta</p>
            <p class="mt-1 text-sm text-white/50">Una moto, un viaje, un fondo de emergencia…</p>
        </a>
    @else
        <div class="mt-8 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($goals as $i => $g)
                <div class="fin-rise" style="--i: {{ $i }}">
                    <a href="{{ route('goals.show', $g['id']) }}" class="glass-card lift block overflow-hidden rounded-3xl">
                        <x-goal-cover :name="$g['name']" :image="$g['image_url']" class="h-40" title-class="text-xl" />
                        <div class="p-5">
                            <div class="flex items-baseline justify-between gap-2">
                                <span class="money text-xl font-bold">{{ money($g['saved']) }}</span>
                                <span class="text-sm font-semibold text-orange-300">{{ $g['percent'] }}%</span>
                            </div>
                            <p class="money text-xs text-white/50">guardado de {{ money($g['target_amount']) }}</p>
                            <div class="mt-3 h-2 overflow-hidden rounded-full bg-black/35">
                                <div class="grow-w h-full rounded-full bg-gradient-to-r from-orange-500 to-amber-300" style="width: {{ $g['percent'] }}%; --i: {{ $i }}"></div>
                            </div>
                            <p @class(['mt-3 flex items-center gap-1.5 text-xs', 'text-rose-300' => $g['days_left'] < 0 && $g['percent'] < 100, 'text-white/50' => ! ($g['days_left'] < 0 && $g['percent'] < 100)])>
                                <x-icon name="calendar-clock" :size="14" />
                                {{ $g['percent'] >= 100 ? '¡Meta cumplida!' : days_left_label($g['days_left']) }}
                            </p>
                        </div>
                    </a>
                </div>
            @endforeach
        </div>
    @endif
@endsection
