@extends('layouts.glass')

@section('title', $goal['name'])

@php
    $done = $goal['percent'] >= 100;
    $late = $goal['days_left'] < 0 && ! $done;
    // Si el abono/retiro falló la validación, la ventana se vuelve a abrir con el error
    $reopen = $errors->any() ? old('kind', 'deposit') : null;
    $actions = [
        ['label' => 'Agregar', 'kind' => 'deposit', 'icon' => 'plus', 'size' => 30, 'stroke' => 2.6, 'color' => 'bg-gradient-to-b from-emerald-400 to-emerald-600 shadow-emerald-500/30'],
        ['label' => 'Retirar', 'kind' => 'withdraw', 'icon' => 'arrow-down', 'size' => 28, 'stroke' => 2.6, 'color' => 'bg-gradient-to-b from-rose-400 to-rose-600 shadow-rose-500/30'],
        ['label' => 'Editar', 'href' => route('goals.edit', $goal['id']), 'icon' => 'pencil', 'size' => 24, 'stroke' => 2.4, 'color' => 'bg-gradient-to-b from-sky-400 to-blue-600 shadow-sky-500/30'],
    ];
@endphp

@section('content')
    <div class="mx-auto max-w-2xl" x-data="goalContributions({ saved: {{ $goal['saved'] }}, target: {{ $goal['target_amount'] }}, open: @js($reopen) })">
        {{-- Portada con la foto de la meta --}}
        <x-glass-card class="overflow-hidden rounded-[2rem]">
            <x-goal-cover :name="$goal['name']" :image="$goal['image_url']" class="h-64 sm:h-80" title-class="text-3xl sm:text-5xl">
                <a href="{{ route('goals.index') }}" aria-label="Volver a metas"
                   class="absolute top-4 left-4 grid size-10 place-items-center rounded-full bg-black/35 text-white backdrop-blur-md transition hover:bg-black/55">
                    <x-icon name="chevron-left" :size="22" />
                </a>
            </x-goal-cover>

            <div class="flex flex-col items-center px-5 pt-7 pb-8 text-center">
                <p class="money text-4xl font-extrabold tracking-tight sm:text-5xl">{{ money($goal['saved']) }}</p>
                <p class="money mt-1 text-white/55">guardado de {{ money($goal['target_amount']) }}</p>

                <div class="mt-7">
                    <x-progress-ring :percent="$goal['percent']" :size="210" :stroke="13">
                        <div>
                            @if ($done)
                                <x-icon name="sparkles" :size="32" class="mx-auto text-amber-300" />
                            @else
                                <p class="text-4xl font-bold">{{ $goal['percent'] < 1 && $goal['percent'] > 0 ? '<1' : floor($goal['percent']) }}%</p>
                            @endif
                            <p class="text-sm text-white/55">{{ $done ? '¡Meta cumplida!' : 'completado' }}</p>
                        </div>
                    </x-progress-ring>
                </div>

                <p class="money mt-5 text-white/70">{{ $done ? 'Alcanzaste tu objetivo 🎉' : money($goal['remaining']).' restante' }}</p>

                <div class="mt-3 flex flex-wrap justify-center gap-2 text-xs">
                    <span @class(['inline-flex items-center gap-1.5 rounded-full px-3 py-1', 'bg-rose-500/15 text-rose-300' => $late, 'bg-white/5 text-white/60' => ! $late])>
                        <x-icon name="calendar-clock" :size="14" /> {{ format_day($goal['deadline']) }} · {{ days_left_label($goal['days_left']) }}
                    </span>
                    @if (! $done && $goal['monthly_needed'] > 0)
                        <span class="money inline-flex items-center gap-1.5 rounded-full bg-orange-500/15 px-3 py-1 text-orange-200">
                            <x-icon name="trending-up" :size="14" /> {{ money($goal['monthly_needed']) }} al mes para llegar a tiempo
                        </span>
                    @endif
                </div>

                {{-- Botones redondos brillantes con reflejo de cristal --}}
                <div class="mt-8 flex justify-center gap-8 sm:gap-12">
                    @foreach ($actions as $a)
                        @php
                            $tag = isset($a['href']) ? 'a' : 'button';
                        @endphp
                        <div class="flex flex-col items-center gap-2">
                            <{{ $tag }} @if (isset($a['href'])) href="{{ $a['href'] }}" @else type="button" x-on:click="show('{{ $a['kind'] }}')" @endif aria-label="{{ $a['label'] }}">
                                <span class="press-drop on-accent relative grid size-16 place-items-center overflow-hidden rounded-full text-white shadow-lg sm:size-[72px] {{ $a['color'] }}">
                                    <span aria-hidden="true" class="absolute inset-x-2 top-1 h-[45%] rounded-full bg-gradient-to-b from-white/45 to-transparent"></span>
                                    <span aria-hidden="true" class="absolute inset-0 rounded-full shadow-[inset_0_-3px_6px_rgba(0,0,0,0.25),inset_0_1px_1px_rgba(255,255,255,0.6)]"></span>
                                    <span class="relative"><x-icon :name="$a['icon']" :size="$a['size']" :stroke-width="$a['stroke']" /></span>
                                </span>
                            </{{ $tag }}>
                            <span class="text-sm font-medium text-white/80">{{ $a['label'] }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
        </x-glass-card>

        {{-- Historial de abonos y retiros --}}
        <section class="mt-6">
            <h2 class="mb-3 text-lg font-semibold">Movimientos recientes</h2>
            @if (count($contributions) === 0)
                <x-glass-card class="rounded-3xl p-8 text-center text-sm text-white/50">Aún no hay abonos. Toca «Agregar» para empezar.</x-glass-card>
            @else
                <ul class="glass-card divide-y divide-white/10 rounded-3xl px-4">
                    @foreach ($contributions as $c)
                        @php $deposit = $c['amount'] >= 0; @endphp
                        <li x-data="{ confirming: false }" class="group flex items-center gap-3 py-3.5">
                            <span @class(['grid size-10 shrink-0 place-items-center rounded-full', 'bg-emerald-500/15 text-emerald-300' => $deposit, 'bg-rose-500/15 text-rose-300' => ! $deposit])>
                                <x-icon :name="$deposit ? 'plus' : 'minus'" :size="18" />
                            </span>
                            <div class="min-w-0 flex-1">
                                <p @class(['money font-semibold', 'text-emerald-300' => $deposit, 'text-rose-300' => ! $deposit])>{{ $deposit ? '' : '−' }}{{ money(abs($c['amount'])) }}</p>
                                <p class="truncate text-xs text-white/45">{{ format_datetime($c['contributed_at']) }}{{ $c['note'] ? ' · '.$c['note'] : '' }}</p>
                            </div>
                            <form x-show="confirming" x-cloak method="POST" action="{{ route('goals.contributions.destroy', [$goal['id'], $c['id']]) }}" class="flex gap-1">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="rounded-lg bg-rose-500/20 px-2.5 py-1.5 text-xs font-semibold text-rose-200 hover:bg-rose-500/30">Borrar</button>
                                <button type="button" x-on:click="confirming = false" aria-label="Cancelar" class="grid size-8 place-items-center rounded-lg text-white/50 hover:bg-white/10">
                                    <x-icon name="x" :size="16" />
                                </button>
                            </form>
                            <button x-show="!confirming" type="button" x-on:click="confirming = true" aria-label="Borrar movimiento"
                                    class="grid size-8 place-items-center rounded-lg text-white/30 opacity-0 transition group-hover:opacity-100 hover:bg-rose-500/20 hover:text-rose-300 focus:opacity-100">
                                <x-icon name="trash-2" :size="16" />
                            </button>
                        </li>
                    @endforeach
                </ul>
            @endif
        </section>

        {{-- Ventana para abonar o retirar --}}
        <div x-show="open" x-cloak x-on:keydown.escape.window="open = false"
             x-transition:enter="transition duration-200" x-transition:enter-start="opacity-0" x-transition:leave="transition duration-150" x-transition:leave-end="opacity-0"
             class="fixed inset-0 z-40 grid place-items-center bg-black/60 p-4 backdrop-blur-sm" x-on:click.self="open = false">
            <form method="POST" action="{{ route('goals.contributions.store', $goal['id']) }}" x-show="open"
                  x-transition:enter="transition duration-300 ease-[cubic-bezier(0.34,1.4,0.64,1)]" x-transition:enter-start="opacity-0 translate-y-6 scale-95" x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                  x-transition:leave="transition duration-150 ease-in" x-transition:leave-end="opacity-0 translate-y-4 scale-95"
                  class="glass-card glass-dialog w-full max-w-md space-y-5 rounded-3xl p-6" role="dialog" aria-modal="true"
                  :aria-label="kind === 'deposit' ? 'Agregar a la meta' : 'Retirar de la meta'">
                @csrf
                <div class="flex items-center justify-between">
                    <h2 class="text-lg font-semibold">{{ $goal['name'] }}</h2>
                    <button type="button" x-on:click="open = false" aria-label="Cerrar" class="grid size-8 place-items-center rounded-lg text-white/50 hover:bg-white/10">
                        <x-icon name="x" :size="18" />
                    </button>
                </div>

                <x-liquid-segmented full-width name="kind" aria-label="Tipo de movimiento" x-model="kind" :value="$reopen ?? 'deposit'" :options="[
                    ['value' => 'deposit', 'label' => 'Agregar', 'icon' => 'plus'],
                    ['value' => 'withdraw', 'label' => 'Retirar', 'icon' => 'minus'],
                ]" />

                <div>
                    <label for="contribution-amount" class="mb-1.5 block text-sm text-white/70">Monto</label>
                    <input id="contribution-amount" x-ref="amount" name="amount" type="number" inputmode="decimal" min="0.01" step="0.01" placeholder="0.00"
                           :max="kind === 'withdraw' ? saved : null" x-model="amount" x-init="amount = @js((string) old('amount', ''))" class="fin-input text-2xl font-bold">
                    <x-field-error name="amount" />
                    <p x-show="kind === 'withdraw'" class="money mt-1 text-xs text-white/40">Disponible: {{ money($goal['saved']) }}</p>
                </div>

                <div>
                    <label for="contribution-note" class="mb-1.5 block text-sm text-white/70">Nota <span class="text-white/40">(opcional)</span></label>
                    <input id="contribution-note" name="note" maxlength="255" value="{{ old('note') }}" class="fin-input"
                           :placeholder="kind === 'deposit' ? 'Ej. Ahorro de la quincena' : 'Ej. Emergencia'">
                    <x-field-error name="note" />
                </div>

                {{-- Vista previa del progreso resultante --}}
                <div class="rounded-xl bg-white/5 p-3 text-xs">
                    <div class="flex justify-between text-white/60">
                        <span>Quedarías en</span>
                        <span class="money font-semibold text-white" x-text="afterLabel"></span>
                    </div>
                    <div class="mt-2 h-1.5 overflow-hidden rounded-full bg-black/35">
                        <div class="bar-live h-full rounded-full bg-gradient-to-r from-orange-500 to-amber-300" :style="`width: ${afterPercent}%`"></div>
                    </div>
                </div>

                <button type="submit" :disabled="amountNumber <= 0"
                        class="btn-primary on-accent w-full"
                        :class="kind === 'withdraw' ? '!bg-rose-500 !shadow-rose-500/25 hover:!bg-rose-400' : '!bg-emerald-500 !shadow-emerald-500/25 hover:!bg-emerald-400'"
                        x-text="kind === 'deposit' ? 'Agregar a la meta' : 'Retirar de la meta'">Agregar a la meta</button>
            </form>
        </div>
    </div>
@endsection
