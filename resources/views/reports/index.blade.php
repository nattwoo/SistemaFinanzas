@extends('layouts.glass')

@section('title', 'Reportes')

@php
    $positive = $summary['net'] >= 0;
    // Barras del balance general, relativas al mayor de los tres valores
    $biggest = max($summary['income'], $summary['expense'], abs($summary['net']), 1);
    $bars = [
        ['label' => 'Ingresos totales', 'value' => $summary['income'], 'color' => 'from-emerald-500 to-teal-400', 'text' => 'text-emerald-300'],
        ['label' => 'Gastos totales', 'value' => $summary['expense'], 'color' => 'from-rose-500 to-pink-400', 'text' => 'text-rose-300'],
        ['label' => 'Ahorro neto', 'value' => $summary['net'], 'color' => $positive ? 'from-orange-500 to-amber-300' : 'from-rose-600 to-rose-400', 'text' => $positive ? 'text-orange-300' : 'text-rose-300'],
    ];
@endphp

@section('content')
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <h1 class="text-3xl font-bold tracking-tight">Reportes y analítica</h1>
            <p class="mt-1 text-white/60">Resumen financiero de {{ mb_strtolower(month_long($month['value'])) }}.</p>
        </div>
        <x-month-selector :month="$month" :path="route('reports')" />
    </div>

    <div class="mt-8 grid gap-4 sm:grid-cols-2">
        <x-stats-card title="Ingresos totales" :value="money($summary['income'])" icon="trending-up" tone="income"
                      :change="percent_change($summary['income'], $previous['income'])" />
        <x-stats-card title="Gastos totales" :value="money($summary['expense'])" icon="trending-down" tone="expense"
                      :change="percent_change($summary['expense'], $previous['expense'])" good-when="down" />
        <x-stats-card title="Ahorro neto" :value="money($summary['net'])" icon="scale" :tone="$positive ? 'balance' : 'expense'"
                      :change="percent_change($summary['net'], $previous['net'])" />
        <x-stats-card title="Tasa de ahorro" :value="$summary['savings_rate'] === null ? '—' : $summary['savings_rate'].'%'" icon="piggy-bank" tone="info"
                      :hint="$summary['goal_contributions'] != 0 ? money($summary['goal_contributions']).' apartado a metas' : 'Del ingreso que no se gastó'" />
    </div>

    {{-- Balance general: ingresos vs gastos vs ahorro neto --}}
    <x-glass-card as="section" class="mt-6 rounded-3xl p-6">
        <h2 class="font-semibold">Balance general del mes</h2>
        <div class="mt-5 space-y-4">
            @foreach ($bars as $i => $b)
                <div>
                    <div class="mb-1.5 flex justify-between text-sm">
                        <span class="text-white/70">{{ $b['label'] }}</span>
                        <span class="money font-semibold {{ $b['text'] }}">{{ money($b['value']) }}</span>
                    </div>
                    <div class="h-3 overflow-hidden rounded-full bg-black/35">
                        <div class="grow-w h-full rounded-full bg-gradient-to-r {{ $b['color'] }}" style="width: {{ abs($b['value']) / $biggest * 100 }}%; --i: {{ $i }}"></div>
                    </div>
                </div>
            @endforeach
        </div>
        @unless ($positive)
            <p class="mt-4 text-sm text-rose-300">Este mes gastaste más de lo que ingresaste.</p>
        @endunless
    </x-glass-card>

    <div class="mt-6 grid gap-6 lg:grid-cols-5">
        <x-glass-card as="section" class="rounded-3xl p-6 lg:col-span-2">
            <h2 class="font-semibold">Gastos por categoría</h2>
            <p class="mb-5 text-xs text-white/50">Distribución del mes</p>
            <x-charts.pie :slices="$byCategory" />
        </x-glass-card>

        <x-glass-card as="section" class="rounded-3xl p-6 lg:col-span-3">
            <h2 class="font-semibold">Flujo de efectivo mensual</h2>
            <p class="mb-4 text-xs text-white/50">Últimos 12 meses</p>
            <x-charts.line :data="$series" />
        </x-glass-card>
    </div>
@endsection
