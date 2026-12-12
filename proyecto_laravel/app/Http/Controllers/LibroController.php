<?php

namespace App\Http\Controllers;

use App\Models\Libro;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class LibroController extends Controller
{
    // GET /api/v1/libros
    public function index(): JsonResponse
    {
        return response()->json(Libro::with('autor')->get());
    }

    // POST /api/v1/libros
    public function store(Request $request): JsonResponse
    {
        $datos = $request->validate([
            'titulo'   => 'required|string|max:150',
            'anio'     => 'required|integer|min:1000|max:2100',
            'autor_id' => 'required|exists:autores,id',
        ]);

        return response()->json(Libro::create($datos), 201);
    }

    // GET /api/v1/libros/{libro}
    public function show(Libro $libro): JsonResponse
    {
        return response()->json($libro->load('autor'));
    }

    // PUT/PATCH /api/v1/libros/{libro}
    public function update(Request $request, Libro $libro): JsonResponse
    {
        $datos = $request->validate([
            'titulo'   => 'sometimes|required|string|max:150',
            'anio'     => 'sometimes|required|integer|min:1000|max:2100',
            'autor_id' => 'sometimes|required|exists:autores,id',
        ]);

        $libro->update($datos);

        return response()->json($libro);
    }

    // DELETE /api/v1/libros/{libro}
    public function destroy(Libro $libro): JsonResponse
    {
        $libro->delete();

        return response()->json(null, 204);
    }

    // GET /api/v1/libros/recientes
    public function recientes(): JsonResponse
    {
        return response()->json(Libro::where('anio', '>=', 2000)->orderByDesc('anio')->get());
    }

    // GET /api/v1/libros/anio/{anio}
    public function porAnio(int $anio): JsonResponse
    {
        return response()->json(Libro::where('anio', $anio)->get());
    }
}
