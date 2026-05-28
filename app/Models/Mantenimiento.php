<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Mantenimiento extends Model
{
    use HasFactory;

    // Nombre de la tabla en la base de datos
    protected $table = 'mantenimientos';

    // Clave primaria personalizada de tu examen
    protected $primaryKey = 'id_mantenimiento';

    // Campos permitidos para asignación masiva
    protected $fillable = [ 
        'id_equipo',
        'tipo_mantenimiento',
        'descripcion_falla',
        'acciones_realizadas',
        'fecha_mantenimiento'
    ];

    // Un registro de mantenimiento pertenece a un equipo único (Relación Inversa)
    public function equipo()
    {
        return $this->belongsTo(Equipo::class, 'id_equipo', 'id_equipo'); 
    }
}