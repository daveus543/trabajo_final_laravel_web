@extends('layouts.app')

@section('sidebar-filters')
<div class="pt-2">
    <a href="{{ route('catalog.index') }}" class="inline-flex items-center text-xs font-bold uppercase tracking-widest text-slate-400 hover:text-slate-900 transition-all duration-200 group">
        <span class="inline-flex items-center justify-center w-8 h-8 bg-white border border-slate-200 rounded-full shadow-sm group-hover:-translate-x-1 transition duration-200 mr-2 text-slate-800">←</span> 
        Volver
    </a>
</div>
@endsection

@section('content')
<div class="max-w-5xl mx-auto bg-white rounded-3xl border border-slate-100 shadow-xl shadow-slate-200/50 overflow-hidden">
    
    <div class="grid grid-cols-1 md:grid-cols-12 gap-0">
        
        <div class="md:col-span-5 bg-slate-50/60 p-8 flex flex-col justify-center items-center border-b md:border-b-0 md:border-r border-slate-100">
            <div class="w-full aspect-square max-w-[280px] bg-white rounded-2xl overflow-hidden shadow-md border border-white flex items-center justify-center group">
                @if($perfume->image)
                    <img src="{{ $perfume->image }}" alt="{{ $perfume->name }}" class="object-cover h-full w-full transition-transform duration-500 group-hover:scale-105">
                @else
                    <img src="https://placehold.co/400x400/e2e8f0/1e293b?text={{ urlencode($perfume->name) }}" alt="{{ $perfume->name }}" class="object-cover h-full w-full">
                @endif
            </div>
            
            <div class="mt-6 text-center">
                <div class="inline-flex items-center gap-1.5 bg-amber-50 text-amber-600 px-4 py-1.5 rounded-full border border-amber-100 font-black text-sm">
                    ⭐ {{ $perfume->rating }} / 5.0
                </div>
                <p class="text-[11px] text-slate-400 mt-2 font-medium">Basado en {{ $perfume->total_reviews }} opiniones de la comunidad</p>
            </div>
        </div>

        <div class="md:col-span-7 p-8 md:p-10 space-y-8 bg-white">
            
            <div>
                <p class="text-[11px] text-indigo-600 font-extrabold uppercase tracking-widest">{{ $perfume->brand->name }}</p>
                <h2 class="text-3xl font-black text-slate-900 tracking-tight mt-1">{{ $perfume->name }}</h2>
                
                <span class="inline-block bg-slate-100 text-slate-600 text-[10px] uppercase font-bold tracking-wider px-2.5 py-1 rounded-md mt-2.5">
                    📂 {{ $perfume->category->name }}
                </span>
                
                <p class="text-sm text-slate-500 leading-relaxed mt-4 border-l-2 border-slate-200 pl-4 italic">
                    "{{ $perfume->description }}"
                </p>
            </div>

            <div class="border-t border-b border-slate-100 py-4 grid grid-cols-2 gap-4">
                <div class="flex items-center space-x-3">
                    <span class="text-xl">⏱️</span>
                    <div>
                        <p class="text-[10px] text-slate-400 font-bold uppercase tracking-wider">Duración Promedio</p>
                        <p class="text-sm font-extrabold text-slate-800">{{ $perfume->avg_duration }} horas</p>
                    </div>
                </div>
                <div class="flex items-center space-x-3">
                    <span class="text-xl">🌬️</span>
                    <div>
                        <p class="text-[10px] text-slate-400 font-bold uppercase tracking-wider">Proyección / Estela</p>
                        <p class="text-sm font-extrabold text-slate-800 capitalize">{{ $perfume->avg_projection }}</p>
                    </div>
                </div>
            </div>

            @if(session('success'))
                <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 text-xs p-3 rounded-xl font-medium">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-slate-50/50 rounded-2xl p-5 border border-slate-100 shadow-inner">
                <h3 class="text-xs font-bold uppercase tracking-wider text-slate-400 mb-3">Tu Experiencia Personal</h3>

                @auth
                    @if($userReview)
                        <div class="space-y-3">
                            <div class="flex justify-between items-center">
                                <p class="text-xs font-bold text-slate-700">@ {{ auth()->user()->nickname }} (Tú)</p>
                                <span class="text-[11px] font-bold text-amber-600 bg-white border border-slate-200 px-2 py-0.5 rounded-md">⭐ {{ $userReview->rating }}</span>
                            </div>
                            <p class="text-xs text-slate-600 bg-white p-3 rounded-xl border border-slate-100 leading-relaxed">
                                {{ $userReview->comment }}
                            </p>
                            <div class="flex items-center justify-between pt-1">
                                <p class="text-[10px] text-slate-400">⏱️ {{ $userReview->duration }}h | 🌬️ <span class="capitalize">{{ $userReview->projection }}</span></p>
                                
                                <div class="flex items-center gap-3">
                                    <a href="{{ route('reviews.edit', $userReview->id) }}" class="text-blue-500 hover:text-blue-700 text-[11px] font-bold transition">
                                        [ Editar ]
                                    </a>
                                    <form action="{{ route('reviews.destroy', $userReview->id) }}" method="POST" onsubmit="return confirm('¿Eliminar reseña?')">
                                        @csrf 
                                        @method('DELETE')
                                        <button type="submit" class="text-red-500 hover:text-red-700 text-[11px] font-bold transition">
                                            [ Eliminar ]
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @else
                        <form action="{{ route('reviews.store', $perfume->id) }}" method="POST" class="space-y-3">
                            @csrf
                            <div class="grid grid-cols-3 gap-2">
                                <div>
                                    <label class="block text-[10px] font-bold text-slate-400 uppercase mb-1">Nota (1-5)</label>
                                    <input type="number" name="rating" min="1" max="5" required placeholder="Nota" class="w-full bg-white border border-slate-200 rounded-lg p-2 text-xs focus:ring-1 focus:ring-slate-900 outline-none">
                                </div>
                                <div>
                                    <label class="block text-[10px] font-bold text-slate-400 uppercase mb-1">Horas</label>
                                    <input type="number" name="duration" min="1" required placeholder="Horas" class="w-full bg-white border border-slate-200 rounded-lg p-2 text-xs focus:ring-1 focus:ring-slate-900 outline-none">
                                </div>
                                <div>
                                    <label class="block text-[10px] font-bold text-slate-400 uppercase mb-1">Estela</label>
                                    <select name="projection" required class="w-full bg-white border border-slate-200 rounded-lg p-2 text-xs focus:ring-1 focus:ring-slate-900 outline-none cursor-pointer">
                                        <option value="leve">Leve</option>
                                        <option value="moderado" selected>Moderado</option>
                                        <option value="intenso">Intenso</option>
                                    </select>
                                </div>
                            </div>
                            <div>
                                <textarea name="comment" rows="2" required placeholder="Escribe aquí tu opinión sincera..." class="w-full bg-white border border-slate-200 rounded-lg p-2 text-xs focus:ring-1 focus:ring-slate-900 outline-none resize-none"></textarea>
                            </div>
                            <div class="flex justify-end">
                                <button type="submit" class="bg-slate-900 text-white text-[10px] font-bold uppercase tracking-wider px-4 py-2 rounded-lg hover:bg-black transition">
                                    Guardar Reseña
                                </button>
                            </div>
                        </form>
                    @endif
                @else
                    <p class="text-xs text-slate-400 text-center py-2">
                        <a href="{{ route('login') }}" class="font-bold text-slate-600 hover:text-black transition">Inicia sesión</a> para dejar tu reseña.
                    </p>
                @endauth
            </div>

        </div>
    </div>
</div>

<div class="max-w-5xl mx-auto mt-8 space-y-3">
    <div class="flex items-center space-x-2 px-2">
        <span class="w-2 h-2 bg-slate-900 rounded-full"></span>
        <h3 class="text-sm font-bold uppercase tracking-wider text-slate-700">Comentarios de la comunidad</h3>
    </div>
    
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        @php $hasOtherReviews = false; @endphp
        @foreach($perfume->reviews as $review)
            @if(!auth()->check() || $review->user_id !== auth()->id())
            @php $hasOtherReviews = true; @endphp
            <div class="bg-white rounded-2xl p-5 border border-slate-100 shadow-sm flex flex-col justify-between space-y-3">
                <div>
                    <div class="flex justify-between items-start">
                        <div>
                            <p class="text-xs font-bold text-slate-800">@ {{ $review->user->nickname }}</p>
                            <p class="text-[10px] text-slate-400">{{ $review->created_at->format('d/m/Y') }}</p>
                        </div>
                        <span class="text-[11px] font-bold text-amber-500 bg-amber-50/50 border border-amber-100 px-2 py-0.5 rounded-md">⭐ {{ $review->rating }}</span>
                    </div>
                    <p class="text-xs text-slate-500 italic mt-2.5">"{{ $review->comment }}"</p>
                </div>
                <div class="text-[10px] text-slate-400 pt-2 border-t border-slate-50 flex justify-between">
                    <span>⏱️ Duración: <strong>{{ $review->duration }}h</strong></span>
                    <span>🌬️ Proyección: <strong class="capitalize">{{ $review->projection }}</strong></span>
                </div>
            </div>
            @endif
        @endforeach

        @if(!$hasOtherReviews)
        <div class="bg-slate-50 rounded-2xl p-6 text-center border border-slate-200/40 col-span-2">
            <p class="text-xs text-slate-400 font-medium">Aún no hay más opiniones escritas para este perfume.</p>
        </div>
        @endif
    </div>
</div>
@endsection