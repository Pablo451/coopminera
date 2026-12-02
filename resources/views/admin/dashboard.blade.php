<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel de Solicitudes - COOP. MINERA ROSARIO</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <style>
        .admin-header {
            background-color: #112233;
            color: white;
            padding: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 4px solid #d4af37;
        }
        .admin-container {
            max-width: 1200px;
            margin: 30px auto;
            padding: 20px;
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .tabla-solicitudes {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        .tabla-solicitudes th {
            background-color: #112233;
            color: #d4af37;
            padding: 12px;
            text-align: left;
        }
        .tabla-solicitudes td {
            padding: 12px;
            border-bottom: 1px solid #ddd;
        }
        .tabla-solicitudes tr:hover {
            background-color: #f9f9f9;
        }
        .btn-logout {
            background-color: #ff6b6b;
            color: white;
            padding: 8px 15px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-weight: bold;
        }
    </style>
</head>
<body style="background-color: #f4f4f4;">

    <header class="admin-header">
        <h1>Panel de Administración</h1>
        <div>
            <span style="margin-right: 15px;">Bienvenido, <strong>{{ Auth::user()->name }}</strong></span>
            <!-- Formulario seguro para cerrar sesión -->
            <form action="{{ route('logout') }}" method="POST" style="display: inline;">
                @csrf
                <button type="submit" class="btn-logout">Cerrar Sesión</button>
            </form>
        </div>
    </header>

    <main class="admin-container">
        <h2>Listado de Postulantes Recibidos</h2>
        <p>Se muestran los postulantes registrados a través de la página web:</p>
        
        @if(session('success'))
    <div style="background-color: #4CAF50; color: white; padding: 10px; text-align: center; margin-bottom: 15px; border-radius: 4px;">
        {{ session('success') }}
    </div>
@endif
        <table class="tabla-solicitudes">
    <thead>
        <tr>
            <th>ID</th>
            <th>Nombre Completo</th>
            <th>Carnet de Identidad</th>
            <th>Celular</th>
            <th>Edad</th>
            <th>Puesto Postulado</th>
            <th>Experiencia Laboral</th>
            <th>Fecha de Envío</th>
            <th>Acciones</th> <!-- Nueva columna -->
        </tr>
    </thead>
    <tbody>
        @forelse($solicitudes as $solicitud)
            <tr>
                <td>{{ $solicitud->id }}</td>
                <td><strong>{{ $solicitud->nombre }}</strong></td>
                <td>{{ $solicitud->carnet }}</td>
                <td>{{ $solicitud->celular }}</td>
                <td>{{ $solicitud->edad }} años</td>
                <td style="color: #112233; font-weight: bold;">{{ $solicitud->puesto }}</td>
                <td>{{ $solicitud->experiencia }}</td>
                <td>{{ $solicitud->created_at->format('d/m/Y H:i') }}</td>
                <td>
                    <!-- Botón de Editar -->
                    <a href="{{ route('solicitudes.edit', $solicitud->id) }}" style="background-color: #d4af37; color: #112233; padding: 5px 10px; text-decoration: none; font-weight: bold; border-radius: 4px; font-size: 13px; margin-right: 5px;">Editar</a>
                    
                    <!-- Botón de Eliminar con Formulario Seguro y Confirmación -->
                    <form action="{{ route('solicitudes.destroy', $solicitud->id) }}" method="POST" style="display: inline;" onsubmit="return confirm('¿Está completamente seguro de eliminar esta solicitud?');">
                        @csrf
                        @method('DELETE') <!-- Directiva obligatoria para enviar peticiones de borrado -->
                        <button type="submit" style="background-color: #ff6b6b; color: white; padding: 5px 10px; border: none; border-radius: 4px; font-weight: bold; font-size: 13px; cursor: pointer;">Eliminar</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="9" style="text-align: center; color: #888;">No se han recibido solicitudes todavía.</td>
            </tr>
        @endforelse
    </tbody>
</table>
    </main>

</body>
</html>
