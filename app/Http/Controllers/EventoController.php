<?php

namespace App\Http\Controllers;

use App\Models\Evento;
use Illuminate\Http\Request;

class EventoController extends Controller
{
    // Listar eventos (con filtros) + nombre de localidad
    public function index(Request $request)
    {
        $query = Evento::with('localidad');

        if ($request->filled('nombre')) {
            $query->where('nombre_evento', 'like', '%' . $request->nombre . '%');
        }

        if ($request->filled('localidades')) {
            $query->whereIn('id_localidad', (array) $request->localidades);
        }

        if ($request->filled('fecha_desde')) {
            $query->whereDate('fecha', '>=', $request->fecha_desde);
        }

        if ($request->filled('fecha_hasta')) {
            $query->whereDate('fecha', '<=', $request->fecha_hasta);
        }

        return $query->latest()->get();
    }

    // Crear evento
    public function store(Request $request)
    {
        $request->validate([
            'nombre_evento' => 'required|string|max:255',
            'fecha' => 'required|date',
            'id_localidad' => 'required|exists:localidades,id',
        ]);

        $evento = Evento::create($request->all());

        return response()->json($evento->load('localidad'), 201);
    }

    // Mostrar un evento (para editar)
    public function show(Evento $evento)
    {
        return $evento->load('localidad');
    }

    // Actualizar evento
    public function update(Request $request, Evento $evento)
    {
        $request->validate([
            'nombre_evento' => 'required|string|max:255',
            'fecha' => 'required|date',
            'id_localidad' => 'required|exists:localidades,id',
        ]);

        $evento->update($request->all());

        return response()->json($evento->load('localidad'));
    }

    // Eliminar evento
    public function destroy(Evento $evento)
    {
        $evento->delete();

        return response()->json(['message' => 'Evento eliminado']);
    }
}
