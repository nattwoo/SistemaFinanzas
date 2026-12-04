{{--
    Formulario de alta y edición de movimientos (antes components/finanzas/transaction-form.tsx).
    $transaction: si viene, es edición · $budgets: límite y gasto del mes actual por categoría
--}}
@php
    $editing = isset($transaction);
    $state = [
        'type' => old('type', $transaction['type'] ?? 'expense'),
        'categoryId' => (string) old('category_id', $transaction['category_id'] ?? ''),
        'amount' => (string) old('amount', $transaction['amount'] ?? ''),
        'occurredAt' => old('occurred_at', $transaction['occurred_at'] ?? ''),
        'categories' => $categories,
        'budgets' => (object) $budgets,
    ];
@endphp
<form method="POST" action="{{ $editing ? route('transactions.update', $transaction['id']) : route('transactions.store') }}"
      x-data="transactionForm({{ Js::from($state) }})" x-on:submit="submitting = true" class="space-y-5">
    @csrf
    @if ($editing)
        @method('PUT')
    @endif

    <div>
        <p class="mb-1.5 block text-sm text-white/70">Tipo</p>
        <x-liquid-segmented full-width name="type" aria-label="Tipo de movimiento" :value="$state['type']" x-model="type" :options="[
            ['value' => 'expense', 'label' => 'Gasto', 'icon' => 'trending-down'],
            ['value' => 'income', 'label' => 'Ingreso', 'icon' => 'trending-up'],
        ]" />
        <x-field-error name="type" />
    </div>

    <div class="grid gap-5 sm:grid-cols-2">
        <div>
            <label for="amount" class="mb-1.5 block text-sm text-white/70">Monto</label>
            <input id="amount" name="amount" type="number" inputmode="decimal" step="0.01" min="0.01" placeholder="0.00"
                   value="{{ $state['amount'] }}" x-model="amount" class="fin-input text-lg font-semibold">
            <p x-show="amountNumber > 0" x-cloak class="mt-1 text-xs text-white/40" x-text="formatMoney(amountNumber)"></p>
            <x-field-error name="amount" />
        </div>

        <div>
            <label for="category_id" class="mb-1.5 block text-sm text-white/70">Categoría</label>
            <select id="category_id" name="category_id" x-model="categoryId" class="fin-input">
                <option value="">Selecciona una categoría</option>
                {{-- Solo se muestran las categorías del tipo elegido --}}
                <template x-for="c in available" :key="c.id">
                    <option :value="String(c.id)" x-text="c.name" :selected="String(c.id) === categoryId"></option>
                </template>
            </select>
            <x-field-error name="category_id" />
        </div>
    </div>

    {{--
        Indicador en vivo: cuánto del presupuesto de la categoría quedaría consumido con este gasto.
        La parte clara de la barra es lo que ya llevabas; la brillante, lo que agrega este movimiento.
    --}}
    <template x-if="preview">
        <div class="mt-3 rounded-xl border border-white/10 bg-white/5 p-3 text-xs">
            <div class="flex items-center justify-between gap-2">
                <span class="flex items-center gap-1.5 text-white/60"><x-icon name="wallet" :size="14" /> Presupuesto del mes</span>
                <span class="font-semibold" :class="preview.status.text" x-text="`${preview.percent}% · ${preview.status.label}`"></span>
            </div>
            <div class="relative mt-2 h-2 overflow-hidden rounded-full bg-black/35">
                <div class="bar-live absolute inset-y-0 left-0 rounded-full bg-gradient-to-r" :class="preview.status.bar" :style="`width: ${preview.after}%`"></div>
                <div class="bar-live absolute inset-y-0 left-0 rounded-full bg-white/35" :style="`width: ${preview.before}%`"></div>
            </div>
            <p class="money mt-1.5 text-white/50">
                <span x-text="preview.text"></span><span x-show="preview.over" class="text-rose-300" x-text="` · te pasarías por ${preview.over}`"></span>
            </p>
        </div>
    </template>

    <div>
        <label for="occurred_at" class="mb-1.5 block text-sm text-white/70">Fecha y hora</label>
        <input id="occurred_at" name="occurred_at" type="datetime-local" value="{{ $state['occurredAt'] }}" x-model="occurredAt" class="fin-input">
        <x-field-error name="occurred_at" />
    </div>

    <div>
        <label for="description" class="mb-1.5 block text-sm text-white/70">Descripción / notas <span class="text-white/40">(opcional)</span></label>
        <textarea id="description" name="description" rows="3" maxlength="1000" placeholder="Ej. Tacos con amigos" class="fin-input">{{ old('description', $transaction['description'] ?? '') }}</textarea>
        <x-field-error name="description" />
    </div>

    <div class="flex justify-end gap-3 pt-2">
        <a href="{{ route('transactions.index') }}" class="btn-ghost">Cancelar</a>
        <button type="submit" class="btn-primary on-accent" :disabled="submitting">
            {{ $editing ? 'Guardar cambios' : 'Registrar movimiento' }}
        </button>
    </div>
</form>
