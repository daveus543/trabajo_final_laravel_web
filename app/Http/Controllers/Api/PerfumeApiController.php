<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Perfume;
use Illuminate\Http\Request;

class PerfumeApiController extends Controller
{
    public function index(Request $request)
    {
        $query = Perfume::with(['brand', 'category']);

        // Parámetro 'search' requerido para filtrar por nombre en la API
        if ($request->has('search') && $request->search != '') {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        $perfumes = $query->get()->map(function ($perfume) {
            return [
                'nombre' => $perfume->name,
                'descripcion' => $perfume->description,
                'marca' => $perfume->brand->name,
                'familia olfativa' => $perfume->category->name,
                'duracion' => $perfume->avg_duration . ' horas',
                'proyeccion' => $perfume->avg_projection,
            ];
        });

        return response()->json($perfumes, 200);
    }
}