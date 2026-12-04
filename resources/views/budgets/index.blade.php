@extends('layouts.glass')

@section('title', 'Presupuestos')

@php
    $overall = $totals['budgeted'] > 0 ? round($totals['spent'] / $totals['budgeted'] * 100, 1) : 0;
    $overallStatus = budget_status($overall);
    // Tarjeta cuyo límite falló al guardarse: se reabre en modo edición con el valor escrito
    $editingId = (int) old('budget_id');
@endphp

@section('content')
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <h1 class="text-3xl font-bold tracking-tight">Presupuestos</h1>
            <p class="mt-1 text-white/60">Pon un límite mensual a cada categoría y vigila cuánto llevas.</p>
        </div>
        <x-month-selector :month="$month" :path="route('budgets.index')" />
    </div>

    <div class="mt-8 grid gap-4 sm:grid-cols-3">
        <x-stats-card title="Presupuestado" :value="money($totals['budgeted'])" icon="piggy-bank" tone="balance" />
        <x-stats-card title="Gastado en categorías con límite" :value="money($totals['spent'])" icon="wallet" :tone="$overall >= 100 ? 'expense' : 'income'"
                      :hint="$totals['budgeted'] > 0 ? $overall.'% del total · '.mb_strtolower($overallStatus['label']) : null" />
        <x-stats-card title="Gasto sin presupuesto" :value="money($totals['unbudgeted'])" icon="receipt-text" tone="info" />
    </div>

    {{-- Asignar un límite mensual a una categoría sin presupuesto --}}
    <x-glass-card as="section" class="mt-6 rounded-3xl p-5">
        <h2 class="mb-3 font-semibold">Asignar un límite</h2>
        @if (count($available) === 0)
            <p class="text-sm text-white/50">Todas tus categorías de gasto ya tienen presupuesto.</p>
        @else
            <form method="POST" action="{{ route('budgets.store') }}" x-data="{ submitting: false }" x-on:submit="submitting = true"
                  class="grid gap-3 sm:grid-cols-[1fr_12rem_auto] sm:items-start">
                @csrf
                <div>
                    <select name="category_id" aria-label="Categoría" class="fin-input">
                        <option value="">Elige una categoría de gasto</option>
                        @foreach ($available as $c)
                            <option value="{{ $c->id }}" @selected((string) old('category_id') === (string) $c->id)>{{ $c->name }}</option>
                        @endforeach
                    </select>
                    <x-field-error name="category_id" bag="createBudget" />
                </div>
                <div>
                    <input name="amount" aria-label="Límite mensual" type="number" inputmode="decimal" min="1" step="0.01" placeholder="Límite mensual"
                           value="{{ $errors->createBudget->any() ? old('amount') : '' }}" class="fin-input">
                    <x-field-error name="amount" bag="createBudget" />
                </div>
                <button type="submit" class="btn-primary on-accent" :disabled="submitting">
                    <x-icon name="plus" :size="18" /> Asignar
                </button>
            </form>
        @endif
    </x-glass-card>

    @if (count($budgets) === 0)
        <x-glass-card class="mt-6 rounded-3xl p-10 text-center text-white/60">
            Aún no tienes presupuestos. Elige una categoría arriba para empezar.
        </x-glass-card>
    @else
        <div class="mt-6 grid gap-4 md:grid-cols-2">
            @foreach ($budgets as $i => $b)
                @php
                    $status = budget_status($b['percent']);
                    $hasError = $editingId === $b['id'];
                @endphp
                <div x-data="{ editing: @js($hasError), confirming: false }" class="glass-card fin-rise rounded-3xl p-5" style="--i: {{ $i }}">
                    <div class="flex items-start justify-between gap-3">
                        <div class="flex min-w-0 items-center gap-3">
                            <span class="grid size-10 shrink-0 place-items-center rounded-xl" style="background-color: {{ $b['category']['color'] }}26; color: {{ $b['category']['color'] }}">
                                <x-icon name="wallet" :size="18" />
                            </span>
                            <div class="min-w-0">
                                <h3 class="truncate font-semibold">{{ $b['category']['name'] }}</h3>
                                <span class="mt-0.5 inline-block rounded-full px-2 py-0.5 text-[11px] font-semibold {{ $status['chip'] }}">{{ $status['label'] }}</span>
                            </div>
                        </div>

                        <div class="flex items-center gap-1">
                            <form x-show="confirming" x-cloak method="POST" action="{{ route('budgets.destroy', $b['id']) }}" class="flex items-center gap-1">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="rounded-lg bg-rose-500/20 px-2.5 py-1.5 text-xs font-semibold text-rose-200 hover:bg-rose-500/30">Eliminar</button>
                                <button type="button" x-on:click="confirming = false" aria-label="Cancelar" class="grid size-8 place-items-center rounded-lg text-white/50 hover:bg-white/10">
                                    <x-icon name="x" :size="16" />
                                </button>
                            </form>
                            <button x-show="!confirming" type="button" x-on:click="confirming = true" aria-label="Eliminar presupuesto de {{ $b['category']['name'] }}"
                                    class="grid size-8 place-items-center rounded-lg text-white/40 transition hover:bg-rose-500/20 hover:text-rose-300">
                                <x-icon name="trash-2" :size="16" />
                            </button>
                        </div>
                    </div>

                    <div class="mt-5 flex items-end justify-between gap-3">
                        <div>
                            <p class="text-xs text-white/50">Gastado</p>
                            <p class="money text-2xl font-bold {{ $status['text'] }}">{{ money($b['spent']) }}</p>
                        </div>
                        <div class="text-right">
                            <p class="text-xs text-white/50">Límite mensual</p>
                            <form x-show="editing" @if (! $hasError) x-cloak @endif method="POST" action="{{ route('budgets.update', $b['id']) }}" class="mt-0.5 flex items-center gap-1">
                                @csrf
                                @method('PUT')
                                <input type="hidden" name="budget_id" value="{{ $b['id'] }}">
                                <input name="amount" aria-label="Nuevo límite" type="number" min="1" step="0.01" x-ref="amount"
                                       value="{{ $hasError ? old('amount') : $b['amount'] }}" class="fin-input w-28 !py-1.5 text-right">
                                <button type="submit" aria-label="Guardar límite" class="on-accent grid size-8 place-items-center rounded-lg bg-orange-500/80 text-white hover:bg-orange-500">
                                    <x-icon name="check" :size="16" />
                                </button>
                            </form>
                            <button x-show="!editing" @if ($hasError) x-cloak @endif type="button" title="Cambiar límite"
                                    x-on:click="editing = true; $nextTick(() => $refs.amount.focus())"
                                    class="money font-semibold text-white/90 underline decoration-white/20 decoration-dashed underline-offset-4 hover:decoration-orange-300">
                                {{ money($b['amount']) }}
                            </button>
                            @if ($hasError)
                                <x-field-error name="amount" bag="updateBudget" />
                            @endif
                        </div>
                    </div>

                    {{-- Barra de consumo; si se excede, se llena por completo --}}
                    <div class="mt-4 h-2.5 w-full overflow-hidden rounded-full bg-black/35 p-0.5">
                        <div class="grow-w h-full rounded-full bg-gradient-to-r {{ $status['bar'] }}" style="width: {{ min($b['percent'], 100) }}%; --i: {{ $i }}"></div>
                    </div>
                    <div class="mt-2 flex justify-between text-xs">
                        <span class="font-semibold {{ $status['text'] }}">{{ $b['percent'] }}% consumido</span>
                        <span class="money text-white/50">{{ $b['remaining'] >= 0 ? 'Quedan '.money($b['remaining']) : 'Excedido por '.money(-$b['remaining']) }}</span>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
@endsection
