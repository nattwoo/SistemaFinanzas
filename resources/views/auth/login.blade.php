@extends('layouts.auth')

@section('title', 'Iniciar sesión')
@section('heading', 'Inicia sesión en tu cuenta')
@section('description', 'Escribe tu correo y contraseña para entrar')

@section('content')
    <form method="POST" action="{{ route('login') }}" class="space-y-5" x-data="{ remember: @js((bool) old('remember')), submitting: false }" x-on:submit="submitting = true">
        @csrf
        <div>
            <label for="email" class="mb-1.5 block text-sm text-white/70">Correo electrónico</label>
            <input id="email" name="email" type="email" required autofocus autocomplete="email" placeholder="correo@ejemplo.com" value="{{ old('email') }}" class="fin-input">
            <x-field-error name="email" />
        </div>

        <div>
            <div class="mb-1.5 flex items-center">
                <label for="password" class="text-sm text-white/70">Contraseña</label>
                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}" class="ml-auto text-sm text-orange-300 hover:text-orange-200">¿La olvidaste?</a>
                @endif
            </div>
            <input id="password" name="password" type="password" required autocomplete="current-password" placeholder="Contraseña" class="fin-input">
            <x-field-error name="password" />
        </div>

        <label class="flex items-center gap-3 text-sm text-white/70">
            <x-liquid-toggle x-model="remember" aria-label="Recordarme" />
            <input type="hidden" name="remember" :value="remember ? 1 : 0">
            Recordarme
        </label>

        <button type="submit" class="btn-primary on-accent w-full" :disabled="submitting">
            <x-icon name="loader-circle" :size="16" class="animate-spin" x-show="submitting" x-cloak />
            Entrar
        </button>

        <p class="text-center text-sm text-white/60">
            ¿No tienes cuenta? <a href="{{ route('register') }}" class="text-orange-300 hover:text-orange-200">Regístrate</a>
        </p>
    </form>
@endsection
