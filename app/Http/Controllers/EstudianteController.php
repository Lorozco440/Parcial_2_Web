<?php

namespace App\Http\Controllers;

use App\Models\Estudiante;
use App\Models\Facultad;
use Illuminate\Http\Request;

class EstudianteController extends Controller
{
    public function index(Request $request)
    {
        $facultades = Facultad::all();
        $query = Estudiante::with('facultad');

        if ($request->filled('carne')) {
            $query->whereRaw("CONCAT_WS('-', carne_1, carne_2, carne_3) LIKE ?", ["%{$request->carne}%"]);
        }

        if ($request->filled('facultad_id')) {
            $query->where('facultad_id', $request->facultad_id);
        }

        $estudiantes = $query->get();

        return view('estudiantes.index', compact('estudiantes', 'facultades'));
    }

    public function create()
    {
        $facultades = Facultad::all();
        return view('estudiantes.create', compact('facultades'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'carne_1' => 'required',
            'carne_2' => 'required',
            'carne_3' => 'required',
            'nombre_completo' => 'required',
            'apellidos' => 'required',
            'dpi' => 'required',
            'email' => 'required|email',
            'telefono_movil' => 'required',
            'archivo_dpi' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
            'facultad_id' => 'nullable|exists:facultads,id',
        ]);

        $data = $request->all();

        if ($request->hasFile('archivo_dpi')) {
            $data['archivo_dpi'] = $request->file('archivo_dpi')->store('dpis', 'public');
        }

        Estudiante::create($data);

        return redirect()->route('estudiantes.index')->with('success', 'Estudiante registrado correctamente');
    }

    public function show(Estudiante $estudiante)
    {
        // Aquí puedes mostrar detalles de un estudiante
    }

    public function edit(Estudiante $estudiante)
    {
        // Aquí puedes mostrar el formulario de edición
    }

    public function update(Request $request, Estudiante $estudiante)
    {
        // Aquí puedes actualizar los datos del estudiante
    }

    public function destroy(Estudiante $estudiante)
    {
        // Aquí puedes eliminar el estudiante
    }
}