@extends('layouts.glass')

@section('title', 'Editar '.$goal['name'])

@section('content')
    <h1 class="text-3xl font-bold tracking-tight">Editar meta</h1>
    <p class="mt-1 text-white/60">Cambia la foto, el monto o la fecha límite.</p>

    <x-glass-card class="mt-8 max-w-2xl rounded-3xl p-5 sm:p-7">
        @include('goals._form', ['goal' => $goal])
    </x-glass-card>

    <div x-data="{ confirming: false }" class="mt-6 flex max-w-2xl items-center justify-between gap-3 rounded-2xl border border-rose-400/20 bg-rose-500/5 p-4">
        <p class="text-sm text-white/60">Eliminar la meta borra también sus abonos.</p>
        <form x-show="confirming" x-cloak method="POST" action="{{ route('goals.destroy', $goal['id']) }}" class="flex gap-2">
            @csrf
            @method('DELETE')
            <button type="button" x-on:click="confirming = false" class="rounded-xl px-3 py-2 text-sm text-white/70 hover:bg-white/10">Cancelar</button>
            <button type="submit" class="on-accent rounded-xl bg-rose-500 px-3 py-2 text-sm font-semibold text-white hover:bg-rose-400">Sí, eliminar</button>
        </form>
        <button x-show="!confirming" type="button" x-on:click="confirming = true"
                class="inline-flex items-center gap-1.5 rounded-xl px-3 py-2 text-sm font-medium text-rose-300 hover:bg-rose-500/15">
            <x-icon name="trash-2" :size="16" /> Eliminar meta
        </button>
    </div>
@endsection
