<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fragaria — Catálogo de Perfumes</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 font-sans antialiased">
    <div class="flex min-h-screen">
        
        <aside class="w-64 bg-white p-6 flex flex-col justify-between border-r border-gray-200 sticky top-0 h-screen">
            <div>
                <div class="mb-8">
                    <h1 class="text-2xl font-black tracking-tight text-gray-900">Fragaria</h1>
                    <p class="text-xs text-gray-400 font-medium">RetroSoft Perfume Reviewer</p>
                </div>
                
                @auth
                <div class="bg-gray-50 p-4 rounded-xl mb-6 border border-gray-100">
                    <p class="text-xs font-bold uppercase tracking-wider text-gray-400 mb-1">Usuario activo</p>
                    <p class="text-sm font-bold text-gray-800">@ {{ auth()->user()->nickname }}</p>
                    
                </div>
                @endauth

                @yield('sidebar-filters')
            </div>

            <div class="pt-4 border-t border-gray-100">
                @auth
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="w-full bg-gray-900 text-white py-2.5 px-4 rounded-xl text-sm font-medium hover:bg-red-600 transition duration-200 shadow-sm cursor-pointer">
                            Cerrar sesión
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="block w-full text-center bg-emerald-600 text-white py-2.5 px-4 rounded-xl text-sm font-bold hover:bg-emerald-700 transition duration-200 shadow-sm cursor-pointer">
                        Iniciar sesión
                    </a>
                @endauth
            </div>
        </aside>

        <main class="flex-1 p-8 overflow-y-auto">
            @yield('content')
        </main>

    </div>
</body>
</html>