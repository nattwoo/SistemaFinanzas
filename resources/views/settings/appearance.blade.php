@extends('layouts.glass')

@section('title', 'Apariencia')

@section('content')
    @include('settings._nav')

    <x-glass-card as="section" class="mt-6 max-w-2xl rounded-3xl p-6 sm:p-8" x-data="appearanceSettings">
        <h2 class="font-semibold">Apariencia</h2>
        <p class="mt-0.5 text-sm text-white/50">Elige el tema de la aplicación. «Sistema» sigue la configuración de tu dispositivo.</p>

        <x-liquid-segmented class="mt-6" aria-label="Tema" x-model="appearance" value="system" :options="[
            ['value' => 'light', 'label' => 'Claro', 'icon' => 'sun'],
            ['value' => 'dark', 'label' => 'Oscuro', 'icon' => 'moon'],
            ['value' => 'system', 'label' => 'Sistema', 'icon' => 'monitor'],
        ]" />
    </x-glass-card>
@endsection
