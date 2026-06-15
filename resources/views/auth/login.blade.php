<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fragaria — Iniciar Sesión</title>
    <!-- Cargamos Tailwind CSS por CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 font-sans min-h-screen flex items-center justify-center p-4">

    <div class="max-w-md w-full bg-white rounded-2xl p-8 border border-gray-200 shadow-sm space-y-6">
        
        <div class="text-center">
            <h1 class="text-3xl font-black tracking-tight text-gray-900">Fragaria</h1>
            <p class="text-xs text-gray-400 font-medium uppercase tracking-wider mt-1">RetroSoft Perfume Reviewer</p>
            <h2 class="text-lg font-bold text-gray-700 mt-4">Ingresa a tu cuenta</h2>
        </div>

        <!-- Alertas de errores de credenciales -->
        @if ($errors->any())
            <div class="bg-red-50 border border-red-200 text-red-600 text-xs p-3 rounded-xl font-medium">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('login.post') }}" method="POST" class="space-y-4">
            @csrf
            
            <div>
                <label class="block text-xs font-bold text-gray-400 uppercase tracking-wider mb-1.5">Correo Electrónico</label>
                <input type="email" name="email" value="{{ old('email') }}" required placeholder="ejemplo@correo.com" 
                       class="w-full bg-gray-50 border border-gray-200 rounded-xl p-3 text-sm focus:outline-none focus:ring-2 focus:ring-gray-900 focus:bg-white transition">
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-400 uppercase tracking-wider mb-1.5">Contraseña</label>
                <input type="password" name="password" required placeholder="••••••••" 
                       class="w-full bg-gray-50 border border-gray-200 rounded-xl p-3 text-sm focus:outline-none focus:ring-2 focus:ring-gray-900 focus:bg-white transition">
            </div>

            <button type="submit" class="w-full bg-gray-900 text-white py-3 px-4 rounded-xl text-sm font-bold uppercase tracking-wider hover:bg-black transition duration-200 shadow-sm cursor-pointer">
                Entrar al Sistema
            </button>
        </form>

        <div class="text-center pt-2 space-y-2 flex flex-col">
            <a href="{{ route('register') }}" class="text-xs font-bold text-emerald-600 hover:text-emerald-700 transition">
                ¿No tienes cuenta? Regístrate aquí
            </a>
            <a href="{{ route('catalog.index') }}" class="text-xs font-semibold text-gray-400 hover:text-black transition pt-2">
                ← Volver al catálogo como invitado
            </a>
        </div>

    </div>

</body>
</html>