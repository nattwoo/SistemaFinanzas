@extends('layouts.auth')

@section('title', 'Recuperar contraseña')
@section('heading', '¿Olvidaste tu contraseña?')
@section('description', 'Escribe tu correo y te enviaremos un enlace para restablecerla')

@section('content')
    <form method="POST" action="{{ route('password.email') }}" class="space-y-5" x-data="{ submitting: false }" x-on:submit="submitting = true">
        @csrf
        <div>
            <label for="email" class="mb-1.5 block text-sm text-white/70">Correo electrónico</label>
            <input id="email" name="email" type="email" required autofocus autocomplete="off" placeholder="correo@ejemplo.com" value="{{ old('email') }}" class="fin-input">
            <x-field-error name="email" />
        </div>

        <button type="submit" class="btn-primary on-accent w-full" :disabled="submitting">
            <x-icon name="loader-circle" :size="16" class="animate-spin" x-show="submitting" x-cloak />
            Enviar enlace
        </button>

        <p class="text-center text-sm text-white/60">
            O vuelve a <a href="{{ route('login') }}" class="text-orange-300 hover:text-orange-200">iniciar sesión</a>
        </p>
    </form>
@endsection
