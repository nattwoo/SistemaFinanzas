@extends('layouts.auth')

@section('title', 'Verificar correo')
@section('heading', 'Verifica tu correo')
@section('description', 'Abre el enlace que te enviamos por correo para confirmar tu cuenta')

@section('content')
    @if (session('status') === 'verification-link-sent')
        <div class="mb-5 rounded-xl border border-emerald-400/25 bg-emerald-500/10 px-3 py-2 text-center text-sm text-emerald-300">
            Te enviamos un nuevo enlace de verificación al correo con el que te registraste.
        </div>
    @endif

    <form method="POST" action="{{ route('verification.send') }}" class="space-y-4">
        @csrf
        <button type="submit" class="btn-primary on-accent w-full">Reenviar correo de verificación</button>
    </form>

    <form method="POST" action="{{ route('logout') }}" class="mt-4 text-center">
        @csrf
        <button type="submit" class="text-sm text-orange-300 hover:text-orange-200">Cerrar sesión</button>
    </form>
@endsection
