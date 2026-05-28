<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inventario de Cómputo - Ubicaciones</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; background-color: #f4f6f9; color: #333; }
        .container-custom { max-width: 1000px; margin: 0 auto; background: white; padding: 30px; border-radius: 8px; box-shadow: 0 4px 8px rgba(0,0,0,0.05); }
        h1, h2 { color: #2c3e50; }
        .grid-form { display: grid; grid-template-columns: 1fr 1fr; gap: 15px; background: #f8f9fa; padding: 20px; border-radius: 6px; border: 1px solid #e9ecef; }
        label { font-weight: bold; margin-bottom: 5px; display: block; }
        .grid-form input { width: 100%; padding: 10px; border: 1px solid #ced4da; border-radius: 4px; box-sizing: border-box; }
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
        <h3 class="m-0 fs-4 text-white"> Catálogo de Ubicaciones</h3>
        <div>
            <a href="{{ route('equipos.index') }}" class="btn btn-primary btn-sm fw-bold me-2">
                💻 Ir a Equipos
            </a>
            <a href="{{ route('mantenimientos.index') }}" class="btn btn-warning btn-sm fw-bold">
                🔧 Ir a Mantenimientos
            </a>
        </div>
    </div>     
    
    <h2>Registrar Nueva Ubicación</h2>
    
    <form action="{{ route('ubicaciones.store') }}" method="POST" class="grid-form">
        @csrf
        
        <div>
            <label>Nombre del Área:</label>
            <input type="text" name="nombre_area" placeholder="Ej. Laboratorio de Redes, Sala A" required>
        </div>

        <div>
            <label>Capacidad (Equipos):</label>
            <input type="number" name="capacidad" placeholder="Ej. 25" required>
        </div>

        <button type="submit" class="btn-submit">Guardar Ubicación en Catálogo</button>
    </form>

    <hr style="margin-top: 40px;">

    <h2>Ubicaciones Configuradas</h2>
    <table>
        <thead>
            <tr>
                <th>ID Ubicación</th>
                <th>Nombre del Área</th>
                <th>Capacidad Máxima</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @if($ubicaciones->isEmpty())
                <tr>
                    <td colspan="4" style="text-align: center; color: #777;">No hay ubicaciones registradas en este momento.</td>
                </tr>
            @else
                @foreach($ubicaciones as $ubi)
                    <tr>
                        <td><strong>{{ $ubi->id_ubicacion }}</strong></td>
                        <td>{{ $ubi->nombre_area }}</td>
                        <td>{{ $ubi->capacidad }} equipos</td>
                        <td>
                            <form action="{{ route('ubicaciones.destroy', $ubi->id_ubicacion) }}" method="POST" style="display:inline; padding:0; background:none; border:none; width:auto;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-delete" onclick="return confirm('¿Seguro que deseas eliminar esta ubicación?')">Eliminar</button>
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