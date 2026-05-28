<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Mantenimiento;
use App\Models\Equipo;

class MantenimientoController extends Controller
{
    // Mostrar todos los mantenimientos
    public function index()
    {
        $mantenimientos = Mantenimiento::with('equipo')->get();
        $equipos = Equipo::all(); // Para llenar el select del formulario
        return view('mantenimientos.index', compact('mantenimientos', 'equipos'));
    }

    // Guardar una bitácora de servicio
    public function store(Request $request)
    {
        Mantenimiento::create($request->all());
        return redirect()->route('mantenimientos.index');
    }

    // Eliminar un registro
    public function destroy($id)
    {
        $mantenimiento = Mantenimiento::findOrFail($id);
        $mantenimiento->delete();
        return redirect()->route('mantenimientos.index');
    }
}