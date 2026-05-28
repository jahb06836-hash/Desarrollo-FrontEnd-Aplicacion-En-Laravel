<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inventario de Cómputo - Mantenimientos</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="bg-light p-4">

    <div class="container bg-white p-4 rounded shadow-sm" style="max-width: 1000px;">
        <h1>Sistema de Inventario - Centro de Cómputo</h1>
        <hr>

        <div class="d-flex justify-content-between align-items-center mb-4 bg-dark text-white p-3 rounded shadow-sm">
            <h3 class="m-0 fs-4 text-white"> Catálogo de Mantenimientos</h3>
            <div>
                <a href="{{ route('equipos.index') }}" class="btn btn-primary btn-sm fw-bold me-2">
                    Ir a Equipos
                </a>
                <a href="{{ route('ubicaciones.index') }}" class="btn btn-warning btn-sm fw-bold text-dark">
                    Ir a Ubicaciones
                </a>
            </div>
        </div>    
        
        <h2>Registrar Nuevo Mantenimiento</h2>

        <form action="{{ route('mantenimientos.store') }}" method="POST" class="mb-5 mt-3">
            @csrf
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label fw-bold">Seleccionar Equipo (Llave Foránea):</label>
                    <select name="id_equipo" class="form-select" required>
                        <option value="">-- Selecciona un equipo --</option>
                        @foreach($equipos as $equipo)
                            <option value="{{ $equipo->id_equipo }}">{{ $equipo->marca }} {{ $equipo->modelo }} (S/N: {{ $equipo->num_serie }})</option>
                        @endforeach
                    </select>
                </div>
                
                <div class="col-md-6">
                    <label class="form-label fw-bold">Tipo de Mantenimiento:</label>
                    <select name="tipo_mantenimiento" class="form-select" required>
                        <option value="Preventivo">Preventivo</option>
                        <option value="Correctivo">Correctivo</option>
                    </select>
                </div>
                
                <div class="col-md-6">
                    <label class="form-label fw-bold">Fecha del Servicio:</label>
                    <input type="date" name="fecha_mantenimiento" class="form-control" required>
                </div>
                
                <div class="col-12">
                    <label class="form-label fw-bold">Descripción de la Falla / Diagnóstico:</label>
                    <textarea name="descripcion_falla" class="form-control" rows="2" placeholder="Ej. El equipo no da video / limpieza general" required></textarea>
                </div>
                
                <div class="col-12">
                    <label class="form-label fw-bold">Acciones Realizadas:</label>
                    <textarea name="acciones_realizadas" class="form-control" rows="2" placeholder="Ej. Se cambió la memoria RAM / soplado de componentes" required></textarea>
                </div>
            </div>
            
            <button type="submit" class="btn btn-success w-100 mt-4 fw-bold">Guardar Registro en Bitácora</button>
        </form>

        <hr style="margin-top: 40px;">

        <h2 class="mt-4">Historial de Mantenimientos</h2>
        <table class="table table-bordered table-striped mt-3">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Equipo</th>
                    <th>Tipo</th>
                    <th>Falla</th>
                    <th>Acciones</th>
                    <th>Fecha</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @if($mantenimientos->isEmpty())
                    <tr>
                        <td colspan="7" style="text-align: center; color: #777;">No hay registros de mantenimiento en este momento.</td>
                    </tr>
                @else
                    @foreach($mantenimientos as $manto)
                    <tr>
                        <td><strong>{{ $manto->id_mantenimiento }}</strong></td>
                        <td>{{ $manto->equipo->marca }} {{ $manto->equipo->modelo }}</td>
                        <td>
                            <span class="badge {{ $manto->tipo_mantenimiento == 'Preventivo' ? 'bg-info text-dark' : 'bg-warning text-dark' }} fw-bold">
                                {{ $manto->tipo_mantenimiento }}
                            </span>
                        </td>
                        <td>{{ $manto->descripcion_falla }}</td>
                        <td>{{ $manto->acciones_realizadas }}</td>
                        <td>{{ $manto->fecha_mantenimiento }}</td>
                        <td>
                            <form action="{{ route('mantenimientos.destroy', $manto->id_mantenimiento) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('¿Seguro que deseas eliminar esta bitácora?')">Eliminar</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                @endif
            </tbody>
        </table>
    </div>

</body>
</html>