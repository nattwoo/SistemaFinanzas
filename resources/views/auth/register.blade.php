@extends('layouts.auth')

@section('title', 'Crear cuenta')
@section('heading', 'Crea tu cuenta')
@section('description', 'Escribe tus datos para empezar')

@section('content')
    <form method="POST" action="{{ route('register') }}" class="space-y-5" x-data="{ submitting: false }" x-on:submit="submitting = true">
        @csrf
        <div>
            <label for="name" class="mb-1.5 block text-sm text-white/70">Nombre</label>
            <input id="name" name="name" type="text" required autofocus autocomplete="name" placeholder="Nombre completo" value="{{ old('name') }}" class="fin-input">
            <x-field-error name="name" />
        </div>
        <div>
            <label for="email" class="mb-1.5 block text-sm text-white/70">Correo electrónico</label>
            <input id="email" name="email" type="email" required autocomplete="email" placeholder="correo@ejemplo.com" value="{{ old('email') }}" class="fin-input">
            <x-field-error name="email" />
        </div>
        <div>
            <label for="password" class="mb-1.5 block text-sm text-white/70">Contraseña</label>
            <input id="password" name="password" type="password" required autocomplete="new-password" placeholder="Contraseña" class="fin-input">
            <x-field-error name="password" />
        </div>
        <div>
            <label for="password_confirmation" class="mb-1.5 block text-sm text-white/70">Confirmar contraseña</label>
            <input id="password_confirmation" name="password_confirmation" type="password" required autocomplete="new-password" placeholder="Repite la contraseña" class="fin-input">
            <x-field-error name="password_confirmation" />
        </div>

        <button type="submit" class="btn-primary on-accent w-full" :disabled="submitting">
            <x-icon name="loader-circle" :size="16" class="animate-spin" x-show="submitting" x-cloak />
            Crear cuenta
        </button>

        <p class="text-center text-sm text-white/60">
            ¿Ya tienes cuenta? <a href="{{ route('login') }}" class="text-orange-300 hover:text-orange-200">Inicia sesión</a>
        </p>
    </form>
@endsection
