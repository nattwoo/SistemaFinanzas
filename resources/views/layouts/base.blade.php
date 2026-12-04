<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    {{-- Aplica el tema y el modo privacidad antes de pintar para que no "parpadeen" al recargar --}}
    <script>
        (function () {
            try {
                var appearance = localStorage.getItem('appearance') || 'system';
                var dark = appearance === 'dark' || (appearance === 'system' && window.matchMedia('(prefers-color-scheme: dark)').matches);
                document.documentElement.classList.toggle('dark', dark);
                document.documentElement.dataset.privacy = localStorage.getItem('privacy') === 'on' ? 'on' : 'off';
            } catch (e) {}
        })();
    </script>
    <style>
        html { background-color: #f8f7f4; }
        html.dark { background-color: #0c0c0e; }
    </style>

    <title>@hasSection('title')@yield('title') - @endif{{ config('app.name', 'Laravel') }}</title>

    <link rel="icon" href="/favicon.ico" sizes="any">
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700,800" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')
</head>
<body class="font-sans antialiased">
    @yield('body')
    @stack('scripts')
</body>
</html>
