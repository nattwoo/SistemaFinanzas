{{-- Aviso flotante cuando un gasto acerca o rebasa el presupuesto de su categoría --}}
@php $alert = session('budget_alert'); @endphp
@if ($alert)
    @php $over = $alert['percent'] >= 100; @endphp
    <div role="status" x-data="{ show: false }" x-init="$nextTick(() => (show = true)); setTimeout(() => (show = false), 7000)"
         x-show="show" x-cloak
         x-transition:enter="transition duration-300 ease-out" x-transition:enter-start="opacity-0 -translate-y-4 scale-95" x-transition:enter-end="opacity-100 translate-y-0 scale-100"
         x-transition:leave="transition duration-200 ease-in" x-transition:leave-start="opacity-100 translate-y-0 scale-100" x-transition:leave-end="opacity-0 -translate-y-3 scale-95"
         @class(['glass-card fixed top-4 left-1/2 z-50 flex w-[min(92vw,26rem)] -translate-x-1/2 items-start gap-3 rounded-2xl p-4', 'border-rose-400/40' => $over, 'border-amber-300/40' => ! $over])>
        <span @class(['grid size-9 shrink-0 place-items-center rounded-xl', 'bg-rose-500/20 text-rose-300' => $over, 'bg-amber-500/20 text-amber-300' => ! $over])>
            <x-icon name="triangle-alert" :size="18" />
        </span>
        <div class="min-w-0 flex-1 text-sm">
            <p class="font-semibold">{{ $over ? 'Presupuesto excedido' : 'Presupuesto casi agotado' }}: {{ $alert['category'] }}</p>
            <p class="mt-0.5 text-white/60">
                Llevas <span class="money">{{ money($alert['spent']) }}</span> de <span class="money">{{ money($alert['limit']) }}</span> ({{ $alert['percent'] }}%).
                <a href="{{ route('budgets.index') }}" class="text-orange-300 hover:text-orange-200">Ver presupuestos</a>
            </p>
        </div>
        <button type="button" x-on:click="show = false" aria-label="Cerrar aviso" class="text-white/40 hover:text-white">
            <x-icon name="x" :size="16" />
        </button>
    </div>
@endif
