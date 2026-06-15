@extends('layouts.app')

@section('sidebar-filters')
<div class="pt-2">
    <a href="{{ route('catalog.show', $review->perfume_id) }}" class="inline-flex items-center text-xs font-bold uppercase tracking-widest text-slate-400 hover:text-slate-900 transition-all duration-200 group">
        <span class="inline-flex items-center justify-center w-8 h-8 bg-white border border-slate-200 rounded-full shadow-sm group-hover:-translate-x-1 transition duration-200 mr-2 text-slate-800">←</span> 
        Volver
    </a>
</div>
@endsection

@section('content')
<div class="max-w-xl mx-auto">
    <div class="bg-white rounded-3xl border border-slate-100 shadow-xl p-8 space-y-6">

        <div>
            <h2 class="text-2xl font-black text-slate-900 tracking-tight">Editar Reseña</h2>
            <p class="text-xs text-slate-400 mt-1">Modifica tu opinión sobre <strong>{{ $review->perfume->name }}</strong></p>
        </div>

        @if ($errors->any())
            <div class="bg-red-50 border border-red-200 text-red-600 text-xs p-3 rounded-xl font-medium">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form action="{{ route('reviews.update', $review->id) }}" method="POST" class="space-y-4">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-3 gap-3">
                <div>
                    <label class="block text-[10px] font-bold text-slate-400 uppercase mb-1">Nota (1-5)</label>
                    <input type="number" name="rating" min="1" max="5" required value="{{ $review->rating }}"
                           class="w-full bg-slate-50 border border-slate-200 rounded-lg p-2 text-xs focus:ring-1 focus:ring-slate-900 outline-none">
                </div>
                <div>
                    <label class="block text-[10px] font-bold text-slate-400 uppercase mb-1">Horas</label>
                    <input type="number" name="duration" min="1" required value="{{ $review->duration }}"
                           class="w-full bg-slate-50 border border-slate-200 rounded-lg p-2 text-xs focus:ring-1 focus:ring-slate-900 outline-none">
                </div>
                <div>
                    <label class="block text-[10px] font-bold text-slate-400 uppercase mb-1">Estela</label>
                    <select name="projection" required class="w-full bg-slate-50 border border-slate-200 rounded-lg p-2 text-xs focus:ring-1 focus:ring-slate-900 outline-none cursor-pointer">
                        <option value="leve"     {{ $review->projection == 'leve'     ? 'selected' : '' }}>Leve</option>
                        <option value="moderado" {{ $review->projection == 'moderado' ? 'selected' : '' }}>Moderado</option>
                        <option value="intenso"  {{ $review->projection == 'intenso'  ? 'selected' : '' }}>Intenso</option>
                    </select>
                </div>
            </div>

            <div>
                <label class="block text-[10px] font-bold text-slate-400 uppercase mb-1">Comentario</label>
                <textarea name="comment" rows="4" required
                          class="w-full bg-slate-50 border border-slate-200 rounded-lg p-2 text-xs focus:ring-1 focus:ring-slate-900 outline-none resize-none">{{ $review->comment }}</textarea>
            </div>

            <div class="flex justify-end gap-3 pt-2">
                <a href="{{ route('catalog.show', $review->perfume_id) }}" 
                   class="text-[10px] font-bold uppercase tracking-wider px-4 py-2 rounded-lg border border-slate-200 text-slate-500 hover:bg-slate-50 transition">
                    Cancelar
                </a>
                <button type="submit" class="bg-slate-900 text-white text-[10px] font-bold uppercase tracking-wider px-4 py-2 rounded-lg hover:bg-black transition">
                    Guardar Cambios
                </button>
            </div>
        </form>
    </div>
</div>
@endsection