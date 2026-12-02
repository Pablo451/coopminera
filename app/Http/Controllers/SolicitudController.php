<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Solicitud;

class SolicitudController extends Controller
{
    // Procesa y almacena una postulación enviada de forma pública
    public function store(Request $request)
    {
        // BUENA PRÁCTICA: Validación rigurosa en el Servidor (Filtra entradas sospechosas)
        $validated = $request->validate([
            'nombre'      => 'required|string|max:150',
            'carnet'      => 'required|string|max:20|unique:solicitudes,carnet', // Valida que el CI no esté repetido
            'celular'     => 'required|string|max:20',
            'edad'        => 'required|integer|min:18|max:65',
            'puesto'      => 'required|string|max:100',
            'experiencia' => 'required|string',
        ], [
            // Mensaje personalizado en caso de duplicados
            'carnet.unique' => 'Este Carnet de Identidad ya tiene una postulación en proceso.',
        ]);

        // Guardado seguro mediante Eloquent ORM (Protección automática de consultas preparadas contra SQLi)
        Solicitud::create($validated);

        // Redirecciona de vuelta con un mensaje temporal de confirmación
        return redirect()->back()->with('success', '¡Su solicitud de empleo ha sido enviada con éxito!');
    }

    // Listado protegido que el Administrador visualizará al iniciar sesión
    public function index()
    {
        // Recupera todas las solicitudes ordenadas por la más reciente
        $solicitudes = Solicitud::orderBy('created_at', 'desc')->get();
        
        return view('admin.dashboard', compact('solicitudes'));
    }
    public function edit($id)
{
    $solicitud = Solicitud::findOrFail($id);
    return view('admin.edit', compact('solicitud'));
}

// Procesa los datos modificados y los guarda en la base de datos
public function update(Request $request, $id)
{
    $solicitud = Solicitud::findOrFail($id);
    
    $validated = $request->validate([
        'nombre'      => 'required|string|max:150',
        'carnet'      => 'required|string|max:20|unique:solicitudes,carnet,' . $solicitud->id, // Permite mantener su propio CI
        'celular'     => 'required|string|max:20',
        'edad'        => 'required|integer|min:18|max:65',
        'puesto'      => 'required|string|max:100',
        'experiencia' => 'required|string',
    ]);

    $solicitud->update($validated);

    return redirect()->route('admin.dashboard')->with('success', 'La solicitud se ha actualizado correctamente.');
}

// Elimina permanentemente el registro de la base de datos
public function destroy($id)
{
    $solicitud = Solicitud::findOrFail($id);
    $solicitud->delete();

    return redirect()->route('admin.dashboard')->with('success', 'La solicitud ha sido eliminada con éxito.');
}
}
