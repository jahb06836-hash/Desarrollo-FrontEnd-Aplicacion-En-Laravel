<?php

namespace App\Http\Controllers;

use App\Models\Equipo;
use Illuminate\Http\Request;

class EquipoController extends Controller
{
    // Mostrar todos los equipos (INDEX)
    public function index()
    {
        $equipos = Equipo::all(); // Trae todos los registros
        return view('equipos.index', compact('equipos')); // Envía datos a la vista
    }

    // Guardar nuevo equipo en la BD (STORE)
    public function store(Request $request)
    {
        Equipo::create($request->all()); // Toma todos los datos del formulario y guarda
        return redirect()->route('equipos.index');
    }

    // Eliminar un equipo (DESTROY)
    public function destroy($id)
    {
        Equipo::find($id)->delete(); // Busca por ID y lo elimina
        return redirect()->route('equipos.index');
    }
}