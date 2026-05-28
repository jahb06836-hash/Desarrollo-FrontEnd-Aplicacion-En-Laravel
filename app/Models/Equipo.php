<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Equipo extends Model
{
    use HasFactory;

    // Nombre de la tabla en la base de datos
    protected $table = 'equipos';

    // Clave primaria personalizada de tu examen
    protected $primaryKey = 'id_equipo';

    // Campos permitidos para asignación masiva
    protected $fillable = [ 
        'tipo_equipo',
        'num_serie',
        'marca',
        'modelo',
        'caracteristicas',
        'estado',
        'ubicacion_id'
    ];

    // Un equipo pertenece a una ubicación específica (Relación Inversa)
    public function ubicacion()
    {
        return $this->belongsTo(Ubicacion::class, 'ubicacion_id', 'id_ubicacion');
    }

    // Un equipo puede registrar múltiples mantenimientos en su bitácora
    public function mantenimientos()
    {
        return $this->hasMany(Mantenimiento::class, 'id_equipo', 'id_equipo');
    }
}