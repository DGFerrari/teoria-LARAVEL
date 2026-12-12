<?php

namespace App\Http\Controllers;

use App\Models\Autor;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AutorController extends Controller
{
    // GET /api/v1/autores
    public function index(): JsonResponse
    {
        return response()->json(Autor::all());
    }

    // POST /api/v1/autores
    public function store(Request $request): JsonResponse
    {
        $datos = $request->validate([
            'nombre'       => 'required|string|max:100',
            'nacionalidad' => 'nullable|string|max:50',
        ]);

        return response()->json(Autor::create($datos), 201);
    }

    // GET /api/v1/autores/{autor}   (route model binding: Laravel busca el Autor por id)
    public function show(Autor $autor): JsonResponse
    {
        return response()->json($autor);
    }

    // PUT/PATCH /api/v1/autores/{autor}
    public function update(Request $request, Autor $autor): JsonResponse
    {
        $datos = $request->validate([
            'nombre'       => 'sometimes|required|string|max:100',
            'nacionalidad' => 'nullable|string|max:50',
        ]);

        $autor->update($datos);

        return response()->json($autor);
    }

    // DELETE /api/v1/autores/{autor}
    public function destroy(Autor $autor): JsonResponse
    {
        $autor->delete();

        return response()->json(null, 204);
    }

    // GET /api/v1/autores/{autor}/libros   (ruta anidada)
    public function libros(Autor $autor): JsonResponse
    {
        return response()->json($autor->libros);
    }
}
