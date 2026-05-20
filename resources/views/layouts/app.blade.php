<!DOCTYPE html>
<html lang="es" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Escuela - Inicio')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-school-light text-school-dark font-sans antialiased">

    <x-navbar />

    <main>
        @if (session('success'))
            <div data-flash="success" data-message="{{ session('success') }}" style="display:none"></div>
        @endif
        @yield('content')
    </main>

    <x-footer />

    @stack('scripts')
</body>
</html>
