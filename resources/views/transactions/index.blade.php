@extends('layouts.glass')

@section('title', 'Transacciones')

@php
    $values = [
        'search' => $filters['search'] ?? '',
        'type' => $filters['type'] ?? '',
        'category_id' => isset($filters['category_id']) ? (string) $filters['category_id'] : '',
        'from' => $filters['from'] ?? '',
        'to' => $filters['to'] ?? '',
    ];
    $hasFilters = collect($values)->contains(fn ($v) => $v !== '');
    $balance = $totals['income'] - $totals['expense'];
@endphp

@section('content')
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <h1 class="text-3xl font-bold tracking-tight">Transacciones</h1>
            <p class="mt-1 text-white/60">Tus ingresos y gastos en un solo lugar.</p>
        </div>
        <a href="{{ route('transactions.create') }}" class="btn-primary on-accent">
            <x-icon name="plus" :size="18" /> Nuevo movimiento
        </a>
    </div>

    {{-- Resumen del conjunto filtrado (se reemplaza en vivo al filtrar) --}}
    <div data-live="summary" class="mt-8 grid gap-4 sm:grid-cols-3">
        <x-stats-card title="Ingresos" :value="money($totals['income'])" icon="trending-up" tone="income" />
        <x-stats-card title="Gastos" :value="money($totals['expense'])" icon="trending-down" tone="expense" />
        <x-stats-card title="Balance" :value="money($balance)" icon="scale" tone="balance" />
    </div>

    {{-- Filtros: cada cambio pide la página filtrada y solo reemplaza el resumen y la lista (sin recargar) --}}
    <form method="GET" action="{{ route('transactions.index') }}"
          x-data="liveFilters({ values: {{ Js::from($values) }}, categories: {{ Js::from($categories) }} })"
          x-on:submit.prevent="load()"
          class="glass-card mt-6 grid gap-3 rounded-2xl p-4 sm:grid-cols-2 lg:grid-cols-6" :class="loading && 'opacity-90'">
        <div class="relative sm:col-span-2 lg:col-span-3">
            <x-icon name="search" :size="16" class="pointer-events-none absolute top-1/2 left-3 -translate-y-1/2 text-white/40" />
            <input type="search" name="search" placeholder="Buscar descripción o categoría…" value="{{ $values['search'] }}" x-model="values.search" class="fin-input pl-9">
        </div>

        <x-liquid-segmented full-width name="type" class="sm:col-span-2 lg:col-span-3" aria-label="Filtrar por tipo" :value="$values['type']" x-model="values.type" :options="[
            ['value' => '', 'label' => 'Todos'],
            ['value' => 'income', 'label' => 'Ingresos', 'icon' => 'trending-up'],
            ['value' => 'expense', 'label' => 'Gastos', 'icon' => 'trending-down'],
        ]" />

        <select name="category_id" x-model="values.category_id" class="fin-input sm:col-span-2 lg:col-span-2" aria-label="Categoría">
            <option value="">Todas las categorías</option>
            {{-- Solo las categorías del tipo elegido --}}
            <template x-for="c in visibleCategories" :key="c.id">
                <option :value="String(c.id)" x-text="c.name" :selected="String(c.id) === values.category_id"></option>
            </template>
        </select>

        <input type="date" name="from" value="{{ $values['from'] }}" x-model="values.from" class="fin-input lg:col-span-2" aria-label="Desde">
        <input type="date" name="to" value="{{ $values['to'] }}" x-model="values.to" class="fin-input lg:col-span-2" aria-label="Hasta">

        <button type="button" x-show="hasFilters" @if (! $hasFilters) x-cloak @endif x-on:click="clear()"
                class="inline-flex items-center gap-1.5 text-sm text-orange-300 hover:text-orange-200 sm:col-span-2 lg:col-span-6">
            <x-icon name="x" :size="14" /> Limpiar filtros
        </button>
    </form>

    @error('to')
        <p class="mt-3 text-sm text-rose-400">{{ $message }}</p>
    @enderror

    {{-- Lista + paginación (se reemplaza en vivo al filtrar) --}}
    <div data-live="results">
        @if (count($transactions) === 0)
            <x-glass-card class="mt-6 rounded-2xl p-10 text-center">
                <p class="text-lg font-medium">No hay movimientos</p>
                <p class="mt-1 text-sm text-white/50">{{ $hasFilters ? 'Prueba cambiando o limpiando los filtros.' : 'Registra tu primer ingreso o gasto.' }}</p>
            </x-glass-card>
        @else
            <ul class="mt-6 space-y-3">
                @foreach ($transactions as $i => $t)
                    @php $income = $t['type'] === 'income'; @endphp
                    <li x-data="{ confirming: false }" class="glass-card fin-rise lift-xs flex items-center gap-4 rounded-2xl p-4" style="--i: {{ $i }}">
                        <span class="grid size-11 shrink-0 place-items-center rounded-xl" style="background-color: {{ $t['category']['color'] }}26; color: {{ $t['category']['color'] }}">
                            <x-icon :name="$income ? 'arrow-up-right' : 'arrow-down-right'" />
                        </span>

                        <div class="min-w-0 flex-1">
                            <p class="truncate font-medium">{{ $t['description'] ?: $t['category']['name'] }}</p>
                            <p class="truncate text-xs text-white/50">{{ $t['category']['name'] }} · {{ format_datetime($t['occurred_at']) }}</p>
                        </div>

                        <p @class(['money shrink-0 font-semibold tabular-nums', 'text-emerald-400' => $income, 'text-rose-400' => ! $income])>
                            {{ $income ? '+' : '−' }}{{ money($t['amount']) }}
                        </p>

                        <form x-show="confirming" x-cloak method="POST" action="{{ route('transactions.destroy', $t['id']) }}" class="flex shrink-0 items-center gap-1 text-sm">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="on-accent rounded-lg bg-rose-500/90 px-2.5 py-1.5 font-medium text-white hover:bg-rose-500">Eliminar</button>
                            <button type="button" x-on:click="confirming = false" class="btn-ghost !px-2.5 !py-1.5">No</button>
                        </form>

                        <div x-show="!confirming" class="flex shrink-0 items-center gap-1">
                            <a href="{{ route('transactions.edit', $t['id']) }}" aria-label="Editar"
                               class="grid size-9 place-items-center rounded-lg text-white/60 transition hover:bg-white/10 hover:text-white">
                                <x-icon name="pencil" :size="16" />
                            </a>
                            <button type="button" aria-label="Eliminar" x-on:click="confirming = true"
                                    class="grid size-9 place-items-center rounded-lg text-white/60 transition hover:bg-rose-500/20 hover:text-rose-300">
                                <x-icon name="trash-2" :size="16" />
                            </button>
                        </div>
                    </li>
                @endforeach
            </ul>
        @endif

        {{ $transactions->links('pagination.glass') }}
    </div>
@endsection
