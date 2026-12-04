@extends('layouts.auth')

@section('title', 'Confirmar contraseña')
@section('heading', 'Confirma tu contraseña')
@section('description', 'Es una zona segura de la aplicación. Escribe tu contraseña para continuar')

@section('content')
    <form method="POST" action="{{ route('password.confirm') }}" class="space-y-5" x-data="{ submitting: false }" x-on:submit="submitting = true">
        @csrf
        <div>
            <label for="password" class="mb-1.5 block text-sm text-white/70">Contraseña</label>
            <input id="password" name="password" type="password" required autofocus autocomplete="current-password" placeholder="Contraseña" class="fin-input">
            <x-field-error name="password" />
        </div>

        <button type="submit" class="btn-primary on-accent w-full" :disabled="submitting">
            <x-icon name="loader-circle" :size="16" class="animate-spin" x-show="submitting" x-cloak />
            Confirmar
        </button>
    </form>
@endsection
