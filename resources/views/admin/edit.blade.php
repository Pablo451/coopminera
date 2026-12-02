<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modificar Solicitud - COOP. MINERA ROSARIO</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <style>
        .edit-container { max-width: 600px; margin: 40px auto; padding: 30px; background: white; border-radius: 8px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); border-top: 5px solid #d4af37; }
        .edit-container h2 { color: #112233; margin-bottom: 20px; text-align: center; }
        .btn-update { background-color: #112233; color: white; border: none; padding: 12px 20px; border-radius: 4px; cursor: pointer; font-weight: bold; width: 100%; font-size: 16px; margin-top: 15px; }
        .btn-update:hover { background-color: #1a334d; }
        .btn-cancelar { display: block; text-align: center; margin-top: 15px; color: #ff6b6b; text-decoration: none; font-weight: bold; }
    </style>
</head>
<body style="background-color: #f4f4f4;">

    <div class="edit-container">
        <h2>Modificar Solicitud #{{ $solicitud->id }}</h2>

        <form action="{{ route('solicitudes.update', $solicitud->id) }}" method="POST">
            @csrf
            @method('PUT') <!-- Directiva de Laravel para procesar actualizaciones de datos -->

            <div class="campo-form">
                <label for="nombre">Nombre Completo:</label>
                <input type="text" id="nombre" name="nombre" value="{{ old('nombre', $solicitud->nombre) }}" required>
            </div>

            <div class="campo-form">
                <label for="carnet">Carnet de Identidad:</label>
                <input type="text" id="carnet" name="carnet" value="{{ old('carnet', $solicitud->carnet) }}" required>
            </div>

            <div class="campo-form">
                <label for="celular">Número de Celular:</label>
                <input type="tel" id="celular" name="celular" value="{{ old('celular', $solicitud->celular) }}" required>
            </div>

            <div class="campo-form">
                <label for="edad">Edad:</label>
                <input type="number" id="edad" name="edad" value="{{ old('edad', $solicitud->edad) }}" required min="18" max="65">
            </div>

            <div class="campo-form">
                <label for="puesto">Puesto al que postula:</label>
                <select id="puesto" name="puesto" required>
                    <option value="Personal de Apoyo" {{ old('puesto', $solicitud->puesto) == 'Personal de Apoyo' ? 'selected' : '' }}>Personal de Apoyo</option>
                    <option value="Volquetero" {{ old('puesto', $solicitud->puesto) == 'Volquetero' ? 'selected' : '' }}>Volquetero</option>
                    <option value="Bombero" {{ old('puesto', $solicitud->puesto) == 'Bombero' ? 'selected' : '' }}>Bombero</option>
                    <option value="Operador" {{ old('puesto', $solicitud->puesto) == 'Operador' ? 'selected' : '' }}>Operador</option>
                    <option value="Palero" {{ old('puesto', $solicitud->puesto) == 'Palero' ? 'selected' : '' }}>Palero</option>
                    <option value="Sereno" {{ old('puesto', $solicitud->puesto) == 'Sereno' ? 'selected' : '' }}>Sereno</option>
                </select>
            </div>

            <div class="campo-form">
                <label for="experiencia">Describa su experiencia:</label>
                <textarea id="experiencia" name="experiencia" rows="4" required>{{ old('experiencia', $solicitud->experiencia) }}</textarea>
            </div>

            <button type="submit" class="btn-update">Guardar Cambios</button>
            <a href="{{ route('admin.dashboard') }}" class="btn-cancelar">Cancelar y Volver</a>
        </form>
    </div>

</body>
</html>
