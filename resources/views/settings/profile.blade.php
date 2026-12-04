@extends('layouts.glass')

@section('title', 'Perfil')

@php $user = auth()->user(); @endphp

@section('content')
    @include('settings._nav')

    <x-glass-card as="section" class="mt-6 max-w-2xl rounded-3xl p-6 sm:p-8">
        <h2 class="font-semibold">Información del perfil</h2>
        <p class="mt-0.5 text-sm text-white/50">Actualiza tu nombre y correo electrónico.</p>

        <form method="POST" action="{{ route('profile.update') }}" class="mt-6 space-y-5">
            @csrf
            @method('PATCH')
            <div>
                <label for="name" class="mb-1.5 block text-sm text-white/70">Nombre</label>
                <input id="name" name="name" required autocomplete="name" placeholder="Nombre completo" value="{{ old('name', $user->name) }}" class="fin-input">
                <x-field-error name="name" />
            </div>
            <div>
                <label for="email" class="mb-1.5 block text-sm text-white/70">Correo electrónico</label>
                <input id="email" name="email" type="email" required autocomplete="username" placeholder="correo@ejemplo.com" value="{{ old('email', $user->email) }}" class="fin-input">
                <x-field-error name="email" />
            </div>

            @if ($mustVerifyEmail && $user->email_verified_at === null)
                <div class="rounded-xl border border-amber-300/25 bg-amber-500/10 p-3 text-sm text-white/70">
                    Tu correo no está verificado.
                    <button type="submit" form="send-verification" class="text-orange-300 underline hover:text-orange-200">Reenviar el correo de verificación.</button>
                    @if ($status === 'verification-link-sent')
                        <p class="mt-2 font-medium text-emerald-300">Te enviamos un nuevo enlace de verificación.</p>
                    @endif
                </div>
            @endif

            <div class="flex items-center gap-4">
                <button type="submit" class="btn-primary on-accent">Guardar</button>
                @if ($status === 'profile-updated')
                    <p x-data="{ show: true }" x-show="show" x-init="setTimeout(() => (show = false), 2500)" x-transition.opacity.duration.500ms
                       class="flex items-center gap-1.5 text-sm text-emerald-300"><x-icon name="check" :size="16" /> Guardado</p>
                @endif
            </div>
        </form>

        @if ($mustVerifyEmail && $user->email_verified_at === null)
            <form id="send-verification" method="POST" action="{{ route('verification.send') }}" class="hidden">@csrf</form>
        @endif
    </x-glass-card>

    {{-- Eliminar cuenta --}}
    @php $deleteErrors = $errors->userDeletion; @endphp
    <x-glass-card as="section" class="mt-6 max-w-2xl rounded-3xl p-6 sm:p-8" x-data="{ open: {{ Js::from($deleteErrors->any()) }} }">
        <h2 class="font-semibold">Eliminar cuenta</h2>
        <p class="mt-0.5 text-sm text-white/50">Borra tu cuenta y todos sus datos.</p>

        <div class="mt-5 flex flex-wrap items-center justify-between gap-3 rounded-2xl border border-rose-400/20 bg-rose-500/5 p-4">
            <div class="text-sm">
                <p class="font-medium text-rose-300">Cuidado</p>
                <p class="text-white/60">Esta acción no se puede deshacer.</p>
            </div>
            <button type="button" x-on:click="open = true; $nextTick(() => $refs.password.focus())"
                    class="on-accent rounded-xl bg-rose-500 px-4 py-2.5 text-sm font-semibold text-white hover:bg-rose-400">Eliminar cuenta</button>
        </div>

        <div x-show="open" x-cloak x-on:keydown.escape.window="open = false" x-on:click.self="open = false"
             x-transition:enter="transition duration-200" x-transition:enter-start="opacity-0" x-transition:leave="transition duration-150" x-transition:leave-end="opacity-0"
             class="fixed inset-0 z-40 grid place-items-center bg-black/60 p-4 backdrop-blur-sm">
            <form method="POST" action="{{ route('profile.destroy') }}" x-show="open"
                  x-transition:enter="transition duration-300 ease-[cubic-bezier(0.34,1.4,0.64,1)]" x-transition:enter-start="opacity-0 translate-y-6 scale-95" x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                  class="glass-card glass-dialog w-full max-w-md space-y-5 rounded-3xl p-6" role="dialog" aria-modal="true" aria-labelledby="delete-title">
                @csrf
                @method('DELETE')
                <div>
                    <h3 id="delete-title" class="text-lg font-semibold">¿Seguro que quieres eliminar tu cuenta?</h3>
                    <p class="mt-1 text-sm text-white/60">Se borrarán de forma permanente tus movimientos, presupuestos y metas. Escribe tu contraseña para confirmar.</p>
                </div>
                <div>
                    <label for="delete-password" class="sr-only">Contraseña</label>
                    <input id="delete-password" x-ref="password" name="password" type="password" placeholder="Contraseña" autocomplete="current-password" class="fin-input">
                    <x-field-error name="password" bag="userDeletion" />
                </div>
                <div class="flex justify-end gap-3">
                    <button type="button" x-on:click="open = false" class="btn-ghost">Cancelar</button>
                    <button type="submit" class="on-accent rounded-xl bg-rose-500 px-4 py-2.5 text-sm font-semibold text-white hover:bg-rose-400">Eliminar cuenta</button>
                </div>
            </form>
        </div>
    </x-glass-card>
@endsection
