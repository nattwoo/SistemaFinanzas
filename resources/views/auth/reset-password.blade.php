@extends('layouts.auth')

@section('title', 'Restablecer contraseña')
@section('heading', 'Restablece tu contraseña')
@section('description', 'Escribe tu nueva contraseña')

@section('content')
    <form method="POST" action="{{ route('password.store') }}" class="space-y-5" x-data="{ submitting: false }" x-on:submit="submitting = true">
        @csrf
        <input type="hidden" name="token" value="{{ $token }}">
        <div>
            <label for="email" class="mb-1.5 block text-sm text-white/70">Correo electrónico</label>
            <input id="email" name="email" type="email" required readonly autocomplete="email" value="{{ old('email', $email) }}" class="fin-input">
            <x-field-error name="email" />
        </div>
        <div>
            <label for="password" class="mb-1.5 block text-sm text-white/70">Nueva contraseña</label>
            <input id="password" name="password" type="password" required autofocus autocomplete="new-password" placeholder="Contraseña" class="fin-input">
            <x-field-error name="password" />
        </div>
        <div>
            <label for="password_confirmation" class="mb-1.5 block text-sm text-white/70">Confirmar contraseña</label>
            <input id="password_confirmation" name="password_confirmation" type="password" required autocomplete="new-password" placeholder="Repite la contraseña" class="fin-input">
            <x-field-error name="password_confirmation" />
        </div>

        <button type="submit" class="btn-primary on-accent w-full" :disabled="submitting">
            <x-icon name="loader-circle" :size="16" class="animate-spin" x-show="submitting" x-cloak />
            Restablecer contraseña
        </button>
    </form>
@endsection
