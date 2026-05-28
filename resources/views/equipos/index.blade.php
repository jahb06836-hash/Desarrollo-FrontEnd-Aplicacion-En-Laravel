<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inventario de Cómputo - Equipos</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; background-color: #f4f6f9; color: #333; }
        .container-custom { max-width: 1000px; margin: 0 auto; background: white; padding: 30px; border-radius: 8px; box-shadow: 0 4px 8px rgba(0,0,0,0.05); }
        h1, h2 { color: #2c3e50; }
        /* Se cambió el nombre de form a .grid-form para que Bootstrap no choque con los inputs globales */
        .grid-form { display: grid; grid-template-columns: 1fr 1fr; gap: 15px; background: #f8f9fa; padding: 20px; border-radius: 6px; border: 1px solid #e9ecef; }
        .full-width { grid-column: span 2; }
        label { font-weight: bold; margin-bottom: 5px; display: block; }
        .grid-form input, .grid-form select, .grid-form textarea { width: 100%; padding: 10px; border: 1px solid #ced4da; border-radius: 4px; box-sizing: border-box; }
        button.btn-submit { padding: 12px 20px; border: none; border-radius: 4px; cursor: pointer; font-weight: bold; background-color: #28a745; color: white; grid-column: span 2; font-size: 16px; }
        button.btn-submit:hover { background-color: #218838; }
        .btn-delete { background-color: #dc3545; color: white; padding: 6px 12px; font-size: 13px; border: none; border-radius: 4px; cursor: pointer; }
        .btn-delete:hover { background-color: #c82333; }
        table { width: 100%; border-collapse: collapse; margin-top: 30px; }
        th, td { padding: 12px; text-align: left; border-bottom: 1px solid #dee2e6; }
        th { background-color: #e9ecef; color: #495057; }
        tr:hover { background-color: #f1f3f5; }
    </style>
</head>
<body class="bg-light">

<div class="container-custom my-4">
    <h1>Sistema de Inventario - Centro de Cómputo</h1>
    <hr>

    <div class="d-flex justify-content-between align-items-center mb-4 bg-dark text-white p-3 rounded shadow-sm">
        <h3 class="m-0 fs-4 text-white">💻 Gestión de Equipos</h3>
        <div>
            <a href="{{ route('ubicaciones.index') }}" class="btn btn-info btn-sm fw-bold me-2 text-dark">
                📍 Ir a Ubicaciones
            </a>
            <a href="{{ route('mantenimientos.index') }}" class="btn btn-warning btn-sm fw-bold">
                🔧 Ir a Mantenimientos
            </a>
        </div>
    </div>     
    
    <h2>Registrar Nuevo Equipo</h2>
    
    <form action="{{ route('equipos.store') }}" method="POST" class="grid-form">
        @csrf
        
        <div>
            <label>Tipo de Equipo:</label>
            <input type="text" name="tipo_equipo" placeholder="Ej. CPU, Laptop, Monitor" required>
        </div>

        <div>
            <label>Número de Serie (Único):</label>
            <input type="text" name="num_serie" placeholder="Ej. S4NFJ93K" required>
        </div>

        <div>
            <label>Marca:</label>
            <input type="text" name="marca" placeholder="Ej. HP, Dell, Lenovo" required>
        </div>

        <div>
            <label>Modelo:</label>
            <input type="text" name="modelo" placeholder="Ej. ThinkPad L14" required>
        </div>

        <div class="full-width">
            <label>Características (RAM, Procesador, Disco Duro):</label>
            <textarea name="caracteristicas" rows="3" placeholder="Ej. 16GB RAM, Core i5, 512GB SSD" required></textarea>
        </div>

        <div>
            <label>Estado del Equipo:</label>
            <select name="estado" required>
                <option value="Disponible">Disponible</option>
                <option value="En uso">En uso</option>
                <option value="En mantenimiento">En mantenimiento</option>
                <option value="Dado de baja">Dado de baja</option>
            </select>
        </div>

        <div>
            <label>ID de Ubicación (Llave Foránea):</label>
            <input type="number" name="ubicacion_id" placeholder="Ej. 1" required>
        </div>

        <button type="submit" class="btn-submit">Guardar Equipo en Inventario</button>
    </form>

    <hr style="margin-top: 40px;">

    <h2>Equipos Registrados</h2>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Tipo</th>
                <th>Num. Serie</th>
                <th>Marca/Modelo</th>
                <th>Estado</th>
                <th>Ubicación</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @if($equipos->isEmpty())
                <tr>
                    <td colspan="7" style="text-align: center; color: #777;">No hay equipos registrados en este momento.</td>
                </tr>
            @else
                @foreach($equipos as $equipo)
                    <tr>
                        <td>{{ $equipo->id_equipo }}</td>
                        <td>{{ $equipo->tipo_equipo }}</td>
                        <td><code>{{ $equipo->num_serie }}</code></td>
                        <td>{{ $equipo->marca }} {{ $equipo->modelo }}</td>
                        <td><strong>{{ $equipo->estado }}</strong></td>
                        <td>Área #{{ $equipo->ubicacion_id }}</td>
                        <td>
                            <form action="{{ route('equipos.destroy', $equipo->id_equipo) }}" method="POST" style="display:inline; padding:0; background:none; border:none; width:auto;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-delete" onclick="return confirm('¿Seguro que deseas eliminar este equipo?')">Eliminar</button>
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