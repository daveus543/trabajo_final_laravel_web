<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fragaria — Registro de Usuario</title>
    <!-- Cargamos Tailwind CSS por CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 font-sans min-h-screen flex items-center justify-center p-4">

    <div class="max-w-md w-full bg-white rounded-2xl p-8 border border-gray-200 shadow-sm space-y-6">
        
        <div class="text-center">
            <h1 class="text-3xl font-black tracking-tight text-gray-900">Fragaria</h1>
            <p class="text-xs text-gray-400 font-medium uppercase tracking-wider mt-1">RetroSoft Perfume Reviewer</p>
            <h2 class="text-lg font-bold text-gray-700 mt-4">Crea tu cuenta nueva</h2>
        </div>

        <!-- Alertas de errores de validación -->
        @if ($errors->any())
            <div class="bg-red-50 border border-red-200 text-red-600 text-xs p-3 rounded-xl font-medium">
                <ul class="list-disc list-inside space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('register.post') }}" method="POST" class="space-y-4">
            @csrf
            
            <!-- Nickname -->
            <div>
                <label class="block text-xs font-bold text-gray-400 uppercase tracking-wider mb-1.5">Nickname / Usuario</label>
                <input type="text" name="nickname" value="{{ old('nickname') }}" required placeholder="Ej: cesarmora" 
                       class="w-full bg-gray-50 border border-gray-200 rounded-xl p-3 text-sm focus:outline-none focus:ring-2 focus:ring-gray-900 focus:bg-white transition">
            </div>

            <!-- Nombres y Apellidos en fila -->
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-gray-400 uppercase tracking-wider mb-1.5">Nombres</label>
                    <input type="text" name="nombres" value="{{ old('nombres') }}" required placeholder="César" 
                           class="w-full bg-gray-50 border border-gray-200 rounded-xl p-3 text-sm focus:outline-none focus:ring-2 focus:ring-gray-900 focus:bg-white transition">
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-400 uppercase tracking-wider mb-1.5">Apellidos</label>
                    <input type="text" name="apellidos" value="{{ old('apellidos') }}" required placeholder="Mora" 
                           class="w-full bg-gray-50 border border-gray-200 rounded-xl p-3 text-sm focus:outline-none focus:ring-2 focus:ring-gray-900 focus:bg-white transition">
                </div>
            </div>

            <!-- Correo Electrónico -->
            <div>
                <label class="block text-xs font-bold text-gray-400 uppercase tracking-wider mb-1.5">Correo Electrónico</label>
                <input type="email" name="email" value="{{ old('email') }}" required placeholder="cesar@correo.com" 
                       class="w-full bg-gray-50 border border-gray-200 rounded-xl p-3 text-sm focus:outline-none focus:ring-2 focus:ring-gray-900 focus:bg-white transition">
            </div>

            <!-- Contraseñas -->
            <div>
                <label class="block text-xs font-bold text-gray-400 uppercase tracking-wider mb-1.5">Contraseña</label>
                <input type="password" name="password" required placeholder="Mínimo 6 caracteres" 
                       class="w-full bg-gray-50 border border-gray-200 rounded-xl p-3 text-sm focus:outline-none focus:ring-2 focus:ring-gray-900 focus:bg-white transition">
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-400 uppercase tracking-wider mb-1.5">Confirmar Contraseña</label>
                <input type="password" name="password_confirmation" required placeholder="Repite tu contraseña" 
                       class="w-full bg-gray-50 border border-gray-200 rounded-xl p-3 text-sm focus:outline-none focus:ring-2 focus:ring-gray-900 focus:bg-white transition">
            </div>

            <button type="submit" class="w-full bg-emerald-600 text-white py-3 px-4 rounded-xl text-sm font-bold uppercase tracking-wider hover:bg-emerald-700 transition duration-200 shadow-sm cursor-pointer">
                Registrarme e Ingresar
            </button>
        </form>

        <div class="text-center pt-2">
            <a href="{{ route('login') }}" class="text-xs font-bold text-gray-500 hover:text-black transition">
                ¿Ya tienes una cuenta? Inicia sesión aquí
            </a>
        </div>

    </div>

</body>
</html>