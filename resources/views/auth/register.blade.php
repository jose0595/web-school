<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Admin Registro - Escuela</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gradient-to-br from-school-blue via-school-navy to-school-dark min-h-screen flex items-center justify-center p-4 font-sans antialiased">
    <div class="w-full max-w-md">
        <div class="text-center mb-8">
            <div class="w-16 h-16 bg-school-orange rounded-2xl flex items-center justify-center mx-auto mb-4 shadow-lg shadow-school-orange/25">
                <span class="text-white font-bold text-2xl">E</span>
            </div>
            <h1 class="text-2xl font-bold text-white">Crear Cuenta</h1>
            <p class="text-white/60 mt-1">Regístrate para gestionar el panel</p>
        </div>

        <div class="bg-white/10 backdrop-blur-xl rounded-2xl p-8 border border-white/10 shadow-2xl">
            @if ($errors->any())
            <div class="mb-6 p-4 bg-red-500/10 border border-red-500/20 text-red-400 rounded-xl text-sm">
                <ul class="list-disc list-inside space-y-1">
                    @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            @endif

            <form method="POST" action="{{ route('admin.register') }}" class="space-y-5">
                @csrf
                <div>
                    <label for="name" class="block text-sm font-medium text-white/80 mb-2">Nombre completo</label>
                    <input type="text" name="name" id="name" value="{{ old('name') }}" required autofocus
                        class="w-full px-4 py-3 rounded-xl bg-white/10 border border-white/20 text-white placeholder-white/40 focus:border-school-orange focus:ring-2 focus:ring-school-orange/20 transition outline-none"
                        placeholder="Admin">
                </div>
                <div>
                    <label for="email" class="block text-sm font-medium text-white/80 mb-2">Correo electrónico</label>
                    <input type="email" name="email" id="email" value="{{ old('email') }}" required
                        class="w-full px-4 py-3 rounded-xl bg-white/10 border border-white/20 text-white placeholder-white/40 focus:border-school-orange focus:ring-2 focus:ring-school-orange/20 transition outline-none"
                        placeholder="admin@escuela.edu.mx">
                </div>
                <div>
                    <label for="password" class="block text-sm font-medium text-white/80 mb-2">Contraseña</label>
                    <input type="password" name="password" id="password" required
                        class="w-full px-4 py-3 rounded-xl bg-white/10 border border-white/20 text-white placeholder-white/40 focus:border-school-orange focus:ring-2 focus:ring-school-orange/20 transition outline-none"
                        placeholder="Min. 8 caracteres">
                </div>
                <div>
                    <label for="password_confirmation" class="block text-sm font-medium text-white/80 mb-2">Confirmar contraseña</label>
                    <input type="password" name="password_confirmation" id="password_confirmation" required
                        class="w-full px-4 py-3 rounded-xl bg-white/10 border border-white/20 text-white placeholder-white/40 focus:border-school-orange focus:ring-2 focus:ring-school-orange/20 transition outline-none"
                        placeholder="Repite la contraseña">
                </div>
                <button type="submit"
                    class="w-full py-3 bg-school-orange text-white font-semibold rounded-xl hover:bg-school-orange/90 transition-all shadow-lg shadow-school-orange/25 hover:shadow-xl hover:-translate-y-0.5">
                    Crear Cuenta
                </button>
            </form>

            <div class="mt-6 text-center space-y-2">
                <p class="text-sm text-white/40">¿Ya tienes cuenta?
                    <a href="{{ route('admin.login') }}" class="text-school-orange hover:text-school-orange/80 transition font-medium">Inicia sesión</a>
                </p>
                <a href="{{ route('home') }}" class="text-sm text-white/40 hover:text-white/60 transition block">
                    &larr; Volver al sitio
                </a>
            </div>
        </div>
    </div>
</body>
</html>
