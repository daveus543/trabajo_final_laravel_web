@extends('layouts.app')

@section('sidebar-filters')
<!-- Sidebar de Filtros con fondo azul sutil -->
<form action="{{ route('catalog.index') }}" method="GET" class="space-y-6 pt-2">
    
    <div>
        <div class="flex items-center gap-2 mb-3">
            <span class="text-sm">🔍</span>
            <h3 class="text-xs font-black uppercase tracking-widest text-blue-400">Buscar Fragancia</h3>
        </div>
        <div class="relative">
            <input type="text" name="search" id="search-input" value="{{ request('search') }}" placeholder="Nombre del perfume..." 
                   oninput="filtrarPerfumes(this.value)"
                   class="w-full bg-blue-50/50 border border-blue-100 rounded-xl px-3.5 py-2.5 text-xs focus:outline-none focus:ring-1 focus:ring-blue-600 focus:bg-white transition duration-200 shadow-sm">
        </div>
    </div>

    <div class="border-t border-blue-50 pt-4">
        <h3 class="text-xs font-black uppercase tracking-widest text-blue-400 mb-3.5">Filtrar por marca</h3>
        <div class="space-y-2.5">
            <label class="flex items-center text-xs font-medium text-slate-600 cursor-pointer group">
                <input type="radio" name="brand" value="all" {{ request('brand', 'all') == 'all' ? 'checked' : '' }} onchange="this.form.submit()" class="w-3.5 h-3.5 mr-2.5 accent-blue-600">
                <span class="group-hover:text-blue-900 transition">Todas las marcas</span>
            </label>
            @foreach($brands as $brand)
            <label class="flex items-center text-xs font-medium text-slate-600 cursor-pointer group">
                <input type="radio" name="brand" value="{{ $brand->id }}" {{ request('brand') == $brand->id ? 'checked' : '' }} onchange="this.form.submit()" class="w-3.5 h-3.5 mr-2.5 accent-blue-600">
                <span class="group-hover:text-blue-900 transition">{{ $brand->name }}</span>
            </label>
            @endforeach
        </div>
    </div>

    <div class="border-t border-blue-50 pt-4">
        <h3 class="text-xs font-black uppercase tracking-widest text-blue-400 mb-3.5">Familia Olfativa</h3>
        <div class="space-y-2.5">
            <label class="flex items-center text-xs font-medium text-slate-600 cursor-pointer group">
                <input type="radio" name="category" value="all" {{ request('category', 'all') == 'all' ? 'checked' : '' }} onchange="this.form.submit()" class="w-3.5 h-3.5 mr-2.5 accent-blue-600">
                <span class="group-hover:text-blue-900 transition">Todas</span>
            </label>
            @foreach($categories as $category)
            <label class="flex items-center text-xs font-medium text-slate-600 cursor-pointer group">
                <input type="radio" name="category" value="{{ $category->id }}" {{ request('category') == $category->id ? 'checked' : '' }} onchange="this.form.submit()" class="w-3.5 h-3.5 mr-2.5 accent-blue-600">
                <span class="group-hover:text-blue-900 transition">{{ $category->name }}</span>
            </label>
            @endforeach
        </div>
    </div>
</form>
@endsection

@section('content')
<div class="max-w-5xl mx-auto space-y-6">
    
    <div class="bg-white rounded-2xl p-6 border border-blue-50 shadow-sm flex justify-between items-center">
        <div>
            <h2 class="text-2xl font-black text-slate-900 tracking-tight">Catálogo de Perfumes</h2>
            <p class="text-xs text-slate-400 mt-0.5">Explora las fragancias y las métricas reales de la comunidad.</p>
        </div>
        <div class="text-right hidden sm:block">
            <span class="text-[10px] bg-blue-50 font-bold uppercase tracking-wider text-blue-700 px-2.5 py-1 rounded-md">
                {{ $perfumes->count() }} Disponibles
            </span>
        </div>
    </div>

    <div class="space-y-4" id="perfumes-list">
        @forelse($perfumes as $perfume)
        <div class="bg-white rounded-3xl border border-blue-50 shadow-xl shadow-blue-100/40 overflow-hidden grid grid-cols-1 md:grid-cols-12 gap-0 transition-all duration-300 hover:shadow-blue-200/50"
             data-name="{{ strtolower($perfume->name) }}">
            
            <div class="md:col-span-4 bg-blue-50/40 p-5 flex items-center justify-center border-b md:border-b-0 md:border-r border-blue-50 flex-shrink-0">
                <div class="w-28 h-28 bg-white rounded-2xl overflow-hidden shadow-md border border-white flex items-center justify-center transition-transform duration-300 hover:scale-105">
                    @if($perfume->image)
                        <img src="{{ $perfume->image }}" alt="{{ $perfume->name }}" class="object-cover h-full w-full">
                    @else
                        <img src="https://placehold.co/300x300/e2e8f0/1e293b?text={{ urlencode($perfume->name) }}" alt="{{ $perfume->name }}" class="object-cover h-full w-full">
                    @endif
                </div>
            </div>

            <div class="md:col-span-8 p-6 flex flex-col justify-between space-y-4">
                <div>
                    <div class="flex justify-between items-start gap-4">
                        <div>
                            <p class="text-[10px] text-blue-600 font-extrabold uppercase tracking-widest">{{ $perfume->brand->name }}</p>
                            <h3 class="text-xl font-black text-slate-900 tracking-tight mt-0.5">{{ $perfume->name }}</h3>
                        </div>
                        <a href="{{ route('catalog.show', $perfume->id) }}" class="text-[11px] bg-blue-600 text-white px-4 py-2 rounded-xl font-bold uppercase tracking-wider hover:bg-blue-700 transition duration-200 shadow-sm flex-shrink-0">
                            Detalles →
                        </a>
                    </div>
                    
                    <span class="inline-block bg-blue-50 text-blue-700 text-[10px] font-bold uppercase tracking-wide px-2 py-0.5 rounded mt-2">
                        📂 {{ $perfume->category->name }}
                    </span>

                    <p class="text-xs text-slate-500 mt-3 line-clamp-2 leading-relaxed border-l border-blue-100 pl-3 italic">
                        "{{ $perfume->description }}"
                    </p>
                </div>

                <div class="pt-3 border-t border-blue-50 flex items-center justify-between gap-2">
                    <div class="flex space-x-4 text-[11px] text-slate-400">
                        <p>⏱️ Promedio: <strong class="text-slate-700">{{ $perfume->avg_duration }}h</strong></p>
                        <p>🌬️ Estela: <strong class="capitalize text-slate-700">{{ $perfume->avg_projection }}</strong></p>
                        <p>💬 <strong class="text-slate-700">{{ $perfume->total_reviews }}</strong> reseñas</p>
                    </div>
                    <div class="flex items-center gap-1 bg-amber-50/60 px-2 py-0.5 rounded-lg border border-amber-100/60">
                        @if($perfume->rating !== 'N/A')
                            @for($i = 1; $i <= 5; $i++)
                                @if($i <= round($perfume->rating))
                                    <span class="text-amber-400 text-xs">★</span>
                                @else
                                    <span class="text-gray-300 text-xs">★</span>
                                @endif
                            @endfor
                           
                        @else
                            <span class="text-slate-400 text-[11px] font-normal">Sin reseñas</span>
                        @endif
                    </div>
                </div>
            </div>

        </div>
        @empty
        <div class="bg-blue-50/30 rounded-3xl p-12 text-center border border-blue-100">
            <p class="text-sm font-bold text-slate-700">No se encontraron fragancias</p>
        </div>
        @endforelse
    </div>
</div>

<script>
function filtrarPerfumes(texto) {
    const termino = texto.toLowerCase();
    document.querySelectorAll('[data-name]').forEach(card => {
        if (card.dataset.name.includes(termino)) {
            card.style.display = '';
        } else {
            card.style.display = 'none';
        }
    });
}
</script>
@endsection