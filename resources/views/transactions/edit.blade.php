@extends('layouts.glass')

@section('title', 'Editar movimiento')

@section('content')
    <h1 class="text-3xl font-bold tracking-tight">Editar movimiento</h1>
    <p class="mt-1 text-white/60">Actualiza los datos de este movimiento.</p>

    <x-glass-card class="mt-8 max-w-2xl rounded-3xl p-6 sm:p-8">
        @include('transactions._form', ['transaction' => $transaction])
    </x-glass-card>
@endsection
