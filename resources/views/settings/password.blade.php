@extends('layouts.glass')

@section('title', 'Contraseña')

@section('content')
    @include('settings._nav')

    <x-glass-card as="section" class="mt-6 max-w-2xl rounded-3xl p-6 sm:p-8">
        <h2 class="font-semibold">Cambiar contraseña</h2>
        <p class="mt-0.5 text-sm text-white/50">Usa una contraseña larga y difícil de adivinar.</p>

        <form method="POST" action="{{ route('password.update') }}" class="mt-6 space-y-5">
            @csrf
            @method('PUT')
            <div>
                <label for="current_password" class="mb-1.5 block text-sm text-white/70">Contraseña actual</label>
                <input id="current_password" name="current_password" type="password" autocomplete="current-password" placeholder="Contraseña actual" class="fin-input"
                       @error('current_password') autofocus @enderror>
                <x-field-error name="current_password" />
            </div>
            <div>
                <label for="password" class="mb-1.5 block text-sm text-white/70">Nueva contraseña</label>
                <input id="password" name="password" type="password" autocomplete="new-password" placeholder="Nueva contraseña" class="fin-input"
                       @error('password') autofocus @enderror>
                <x-field-error name="password" />
            </div>
            <div>
                <label for="password_confirmation" class="mb-1.5 block text-sm text-white/70">Confirmar contraseña</label>
                <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" placeholder="Repite la nueva contraseña" class="fin-input">
                <x-field-error name="password_confirmation" />
            </div>

            <div class="flex items-center gap-4">
                <button type="submit" class="btn-primary on-accent">Guardar contraseña</button>
                @if (session('status') === 'password-updated')
                    <p x-data="{ show: true }" x-show="show" x-init="setTimeout(() => (show = false), 2500)" x-transition.opacity.duration.500ms
                       class="flex items-center gap-1.5 text-sm text-emerald-300"><x-icon name="check" :size="16" /> Guardado</p>
                @endif
            </div>
        </form>
    </x-glass-card>
@endsection
