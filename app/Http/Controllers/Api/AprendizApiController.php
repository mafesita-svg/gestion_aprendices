<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Aprendiz;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AprendizApiController extends Controller
{
    // GET /api/aprendices -> Consultar aprendices
    public function index()
    {
        return response()->json(Aprendiz::all(), 200);
    }

    // POST /api/aprendices -> Crear aprendiz
    public function store(Request $request)
    {
        $validated = $request->validate([
            'documento' => ['required', 'string', 'max:30', 'unique:aprendices,documento'],
            'nombre'    => ['required', 'string', 'max:120'],
            'correo'    => ['required', 'email', 'max:120', 'unique:aprendices,correo'],
            'ficha'     => ['nullable', 'string', 'max:30'],
            'estado'    => ['required', 'string', 'max:30'],
        ]);

        $aprendiz = Aprendiz::create($validated);

        return response()->json([
            'message' => 'Aprendiz registrado correctamente',
            'data'    => $aprendiz,
        ], 201);
    }

    // GET /api/aprendices/{aprendiz} -> Consultar un aprendiz
    public function show(Aprendiz $aprendiz)
    {
        return response()->json($aprendiz, 200);
    }

    // PUT /api/aprendices/{aprendiz} -> Actualizar aprendiz
    public function update(Request $request, Aprendiz $aprendiz)
    {
        $validated = $request->validate([
            'documento' => ['sometimes', 'required', 'string', 'max:30', Rule::unique('aprendizs', 'documento')->ignore($aprendiz->id)],
            'nombre'    => ['sometimes', 'required', 'string', 'max:120'],
            'correo'    => ['sometimes', 'required', 'email', 'max:120', Rule::unique('aprendizs', 'correo')->ignore($aprendiz->id)],
            'ficha'     => ['nullable', 'string', 'max:30'],
            'estado'    => ['sometimes', 'required', 'string', 'max:30'],
        ]);

        $aprendiz->update($validated);

        return response()->json([
            'message' => 'Aprendiz actualizado correctamente',
            'data'    => $aprendiz,
        ], 200);
    }

    // DELETE /api/aprendices/{aprendiz} -> Eliminar aprendiz
    public function destroy(Aprendiz $aprendiz)
    {
        $aprendiz->delete();

        return response()->json([
            'message' => 'Aprendiz eliminado correctamente',
        ], 200);
    }
}