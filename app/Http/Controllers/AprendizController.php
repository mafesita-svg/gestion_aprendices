<?php

namespace App\Http\Controllers;

use App\Models\Aprendiz;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AprendizController extends Controller
{
    public function index()
    {
        $aprendices = Aprendiz::orderBy('id', 'desc')->get();

        return view('aprendices.index', compact('aprendices'));
    }

    public function create()
    {
        return view('aprendices.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'documento' => ['required', 'string', 'max:20', 'unique:aprendices,documento'],
            'nombre' => ['required', 'string', 'max:120'],
            'correo' => ['required', 'email', 'max:150', 'unique:aprendices,correo'],
            'ficha' => ['required', 'string', 'max:30'],
            'estado' => ['required', Rule::in(['Activo', 'Inactivo'])],
        ]);

        Aprendiz::create($data);

        return redirect()->route('aprendices.index')
            ->with('success', 'Aprendiz registrado correctamente.');
    }

    public function edit(Aprendiz $aprendiz)
    {
        return view('aprendices.edit', compact('aprendiz'));
    }

    public function update(Request $request, Aprendiz $aprendiz)
    {
        $data = $request->validate([
            'documento' => [
                'required',
                'string',
                'max:20',
                Rule::unique('aprendices', 'documento')->ignore($aprendiz->id),
            ],
            'nombre' => ['required', 'string', 'max:120'],
            'correo' => [
                'required',
                'email',
                'max:150',
                Rule::unique('aprendices', 'correo')->ignore($aprendiz->id),
            ],
            'ficha' => ['required', 'string', 'max:30'],
            'estado' => ['required', Rule::in(['Activo', 'Inactivo'])],
        ]);

        $aprendiz->update($data);

        return redirect()->route('aprendices.index')
            ->with('success', 'Aprendiz actualizado correctamente.');
    }

    public function destroy(Aprendiz $aprendiz)
    {
        $aprendiz->delete();

        return redirect()->route('aprendices.index')
            ->with('success', 'Aprendiz eliminado correctamente.');
    }

    public function reporte(Request $request)
{
    $estado = $request->query('estado');
    $ficha = $request->query('ficha');

    $query = Aprendiz::query();

    if (!empty($estado) && in_array($estado, ['Activo', 'Inactivo'])) {
        $query->where('estado', $estado);
    }

    if (!empty($ficha)) {
        $query->where('ficha', 'like', '%' . $ficha . '%');
    }

    $aprendices = $query->orderBy('id', 'desc')->get();

    // Totales reales desde la base de datos
    $totalGeneral = Aprendiz::count();
    $totalActivos = Aprendiz::where('estado', 'Activo')->count();
    $totalInactivos = Aprendiz::where('estado', 'Inactivo')->count();

    return view('aprendices.reporte', compact(
        'aprendices',
        'estado',
        'ficha',
        'totalGeneral',
        'totalActivos',
        'totalInactivos'
    ));
}
}