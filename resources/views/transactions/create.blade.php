@extends('layouts.glass')

@section('title', 'Nuevo movimiento')

@section('content')
    <h1 class="text-3xl font-bold tracking-tight">Nuevo movimiento</h1>
    <p class="mt-1 text-white/60">Registra un ingreso o un gasto.</p>

    <x-glass-card class="mt-8 max-w-2xl rounded-3xl p-6 sm:p-8">
        @include('transactions._form')
    </x-glass-card>
@endsection
