<?php

namespace App\Http\Controllers;

use App\Models\Facultad;
use Illuminate\Http\Request;

class FacultadController extends Controller
{
    public function create()
    {
        return view('facultades.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:255'
        ]);

        Facultad::create([
            'nombre' => $request->nombre
        ]);

        return redirect()->route('facultades.create')->with('success', 'Facultad creada correctamente');
    }
}