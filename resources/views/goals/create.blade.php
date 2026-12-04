@extends('layouts.glass')

@section('title', 'Nueva meta')

@section('content')
    <h1 class="text-3xl font-bold tracking-tight">Nueva meta de ahorro</h1>
    <p class="mt-1 text-white/60">Ponle foto, monto y fecha a lo que quieres lograr.</p>

    <x-glass-card class="mt-8 max-w-2xl rounded-3xl p-5 sm:p-7">
        @include('goals._form')
    </x-glass-card>
@endsection
