@extends('layouts.glass')

@section('title', 'Dashboard')

@php
    $firstName = explode(' ', auth()->user()->name ?? '')[0] ?? null;
    $monthLabel = month_long($month['value']);
    $expenseTotal = array_sum(array_column($byCategory, 'total'));
    $savingsRate = $totals['income'] > 0 ? round($totals['balance'] / $totals['income'] * 100) : null;
    $navButton = 'grid size-9 place-items-center rounded-full transition';
    $recentCounts = ['all' => count($recent)] + array_count_values(array_column($recent, 'type')) + ['income' => 0, 'expense' => 0];
@endphp

@section('content')
    {{-- Encabezado + selector de mes --}}
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <h1 class="text-3xl font-bold tracking-tight">{{ $firstName ? "Hola, {$firstName} 👋" : 'Resumen' }}</h1>
            <p class="mt-1 text-white/60">Así van tus finanzas.</p>
        </div>

        <div class="flex flex-wrap items-center gap-3">
            <label class="glass-card flex items-center gap-2.5 rounded-full py-1 pr-1.5 pl-4 text-sm text-white/70">
                <x-icon name="eye-off" :size="16" />
                <span class="hidden sm:inline">Privacidad</span>
                <x-liquid-toggle x-model="$store.privacy.on" aria-label="Modo privacidad de montos" />
            </label>

            <div class="glass-card flex items-center gap-1 rounded-full p-1">
                <a href="{{ route('dashboard', ['month' => $month['prev']]) }}" aria-label="Mes anterior" class="{{ $navButton }} text-white/70 hover:bg-white/10">
                    <x-icon name="chevron-left" :size="18" />
                </a>
                <span class="min-w-36 text-center text-sm font-medium">{{ $monthLabel }}</span>
                @if ($month['next'])
                    <a href="{{ route('dashboard', ['month' => $month['next']]) }}" aria-label="Mes siguiente" class="{{ $navButton }} text-white/70 hover:bg-white/10">
                        <x-icon name="chevron-right" :size="18" />
                    </a>
                @else
                    <span aria-hidden="true" class="{{ $navButton }} text-white/20"><x-icon name="chevron-right" :size="18" /></span>
                @endif
            </div>

            <a href="{{ route('transactions.create') }}" class="btn-primary on-accent">
                <x-icon name="plus" :size="18" /> <span class="hidden sm:inline">Nuevo</span>
            </a>
        </div>
    </div>

    <div class="mt-8 grid gap-4 lg:grid-cols-3">
        {{-- Balance del mes --}}
        <div class="glass-card lift-sm relative overflow-hidden rounded-3xl bg-gradient-to-br from-orange-500/40 via-orange-500/15 to-transparent p-6 sm:p-8 lg:col-span-2">
            <div aria-hidden="true" class="absolute -top-12 -right-12 size-56 rounded-full bg-orange-500/40 blur-3xl"></div>
            <p class="relative text-sm text-white/70">Balance de {{ $monthLabel }}</p>
            <p @class(['money relative mt-2 text-4xl font-bold sm:text-5xl', 'text-rose-300' => $totals['balance'] < 0])>{{ money($totals['balance']) }}</p>

            <div class="relative mt-6 flex flex-wrap items-center gap-x-8 gap-y-3 text-sm">
                <div>
                    <p class="text-white/60">Ingresos</p>
                    <p class="money font-semibold text-emerald-300">{{ money($totals['income']) }}</p>
                </div>
                <div>
                    <p class="text-white/60">Gastos</p>
                    <p class="money font-semibold text-rose-300">{{ money($totals['expense']) }}</p>
                </div>
                @if ($savingsRate !== null)
                    <span class="rounded-full border border-white/15 bg-white/10 px-3 py-1 text-xs">
                        {{ $savingsRate >= 0 ? "Ahorraste el {$savingsRate}% de tus ingresos" : 'Gastaste '.abs($savingsRate).'% más de lo que ingresó' }}
                    </span>
                @endif
            </div>
        </div>

        {{-- Gastos por categoría --}}
        <x-glass-card class="rounded-3xl p-6 lg:row-span-2">
            <h2 class="font-semibold">Gastos por categoría</h2>
            <div class="mt-5">
                @if (count($byCategory) === 0)
                    <div class="grid h-52 place-items-center text-center text-sm text-white/50">Sin gastos en {{ $monthLabel }}</div>
                @else
                    <x-charts.donut :slices="$byCategory" />
                    <ul class="mt-6 space-y-2.5">
                        @foreach (array_slice($byCategory, 0, 6) as $c)
                            <li class="flex items-center gap-3 text-sm">
                                <span class="size-2.5 shrink-0 rounded-full" style="background-color: {{ $c['color'] }}"></span>
                                <span class="min-w-0 flex-1 truncate text-white/80">{{ $c['name'] }}</span>
                                <span class="text-white/50 tabular-nums">{{ round($c['total'] / $expenseTotal * 100) }}%</span>
                                <span class="money w-24 text-right font-medium tabular-nums">{{ money($c['total']) }}</span>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>
        </x-glass-card>

        {{-- Ingresos y gastos con variación --}}
        <div class="grid gap-4 sm:grid-cols-2 lg:col-span-2">
            <x-stats-card title="Ingresos" :value="money($totals['income'])" icon="trending-up" tone="income" :change="$changes['income']" good-when="up" />
            <x-stats-card title="Gastos" :value="money($totals['expense'])" icon="trending-down" tone="expense" :change="$changes['expense']" good-when="down" />
        </div>

        {{-- Últimos 6 meses --}}
        <x-glass-card class="rounded-3xl p-6 lg:col-span-2">
            <div class="flex items-center justify-between">
                <h2 class="font-semibold">Últimos 6 meses</h2>
                <div class="flex items-center gap-4 text-xs text-white/60">
                    <span class="flex items-center gap-1.5"><span class="size-2.5 rounded-full bg-emerald-400"></span> Ingresos</span>
                    <span class="flex items-center gap-1.5"><span class="size-2.5 rounded-full bg-rose-400"></span> Gastos</span>
                </div>
            </div>
            <div class="mt-6">
                <x-charts.monthly-bars :data="$monthly" :selected="$month['value']" />
            </div>
        </x-glass-card>

        {{-- Últimos movimientos, filtrables sin recargar --}}
        <x-glass-card class="rounded-3xl p-6" x-data="{ filter: 'all', counts: {{ Js::from($recentCounts) }} }">
            <div class="flex items-center justify-between">
                <h2 class="font-semibold">Recientes</h2>
                <a href="{{ route('transactions.index') }}" class="text-sm text-orange-300 hover:text-orange-200">Ver todo</a>
            </div>

            <x-liquid-segmented size="sm" class="mt-4" aria-label="Filtrar movimientos recientes" x-model="filter" value="all" :options="[
                ['value' => 'all', 'label' => 'Todos'],
                ['value' => 'income', 'label' => 'Ingresos'],
                ['value' => 'expense', 'label' => 'Gastos'],
            ]" />

            @if (count($recent) === 0)
                <p class="mt-6 text-sm text-white/50">Aún no hay movimientos. Registra el primero con el botón “Nuevo”.</p>
            @else
                <p x-show="counts[filter] === 0" x-cloak class="mt-6 text-sm text-white/50">Sin movimientos de este tipo entre los recientes.</p>
                <ul class="mt-4 space-y-3">
                    @foreach ($recent as $t)
                        @php $income = $t['type'] === 'income'; @endphp
                        <li x-show="filter === 'all' || filter === @js($t['type'])" class="flex items-center gap-3">
                            <span class="grid size-9 shrink-0 place-items-center rounded-lg" style="background-color: {{ $t['category']['color'] }}26; color: {{ $t['category']['color'] }}">
                                <x-icon :name="$income ? 'arrow-up-right' : 'arrow-down-right'" :size="16" />
                            </span>
                            <div class="min-w-0 flex-1">
                                <p class="truncate text-sm font-medium">{{ $t['description'] ?: $t['category']['name'] }}</p>
                                <p class="truncate text-xs text-white/50">{{ format_datetime($t['occurred_at']) }}</p>
                            </div>
                            <p @class(['money shrink-0 text-sm font-semibold tabular-nums', 'text-emerald-400' => $income, 'text-rose-400' => ! $income])>
                                {{ $income ? '+' : '−' }}{{ money($t['amount']) }}
                            </p>
                        </li>
                    @endforeach
                </ul>
            @endif
        </x-glass-card>
    </div>
@endsection
