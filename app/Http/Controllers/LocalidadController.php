<?php

namespace App\Http\Controllers;

use App\Models\Localidad;
use Illuminate\Http\Request;

class LocalidadController extends Controller
{
    // Listar localidades con contador de eventos
    public function index()
    {
        return Localidad::withCount('eventos')->get();
    }

    // Crear nueva localidad
    public function store(Request $request)
    {
        $request->validate([
            'nombre_localidad' => 'required|string|max:255',
        ]);

        $localidad = Localidad::create($request->all());

        return response()->json($localidad, 201);
    }
}
