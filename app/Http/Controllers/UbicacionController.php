<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Ubicacion;

class UbicacionController extends Controller
{
    // Mostrar todas las ubicaciones (INDEX)
    public function index()
    {
        $ubicaciones = Ubicacion::all();
        return view('ubicaciones.index', compact('ubicaciones'));
    }

    // Guardar nueva ubicación (STORE)
    public function store(Request $request)
    {
        Ubicacion::create($request->all());
        return redirect()->route('ubicaciones.index');
    }

    // Eliminar una ubicación (DESTROY)
    public function destroy($id)
    {
        $ubicacion = Ubicacion::findOrFail($id);
        $ubicacion->delete();
        return redirect()->route('ubicaciones.index');
    }
}