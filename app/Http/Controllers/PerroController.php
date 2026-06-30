<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PerroController extends Controller
{
    /**
     * Muestra la lista de mascotas y el formulario (para clientes)
     */
    public function index()
    {
        // Para la sustentación, persistimos los registros en la sesión
        $perros = session()->get('perros_sistema', []);
        
        return view('registrar_perro', compact('perros'));
    }

    /**
     * Registra una nueva mascota y gestiona la foto subida
     */
    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:100',
            'edad' => 'required|integer|min:0',
            'tamano' => 'required|string',
            'servicio' => 'required|string',
            'foto' => 'nullable|image|max:2048' // Máximo 2MB
        ]);

        $nombre = $request->input('nombre');
        $edad = $request->input('edad');
        $tamano = $request->input('tamano');
        $servicio = $request->input('servicio');
        $notas = $request->input('notas', 'Sin observaciones especiales.');

        $fotoPath = null;
        if ($request->hasFile('foto')) {
            // Guarda la foto en storage/app/public/perros
            $fotoPath = $request->file('foto')->store('perros', 'public');
        }

        // Obtener la base de datos temporal de perros
        $perros = session()->get('perros_sistema', []);

        // Estructurar el nuevo registro
        $perros[] = [
            'nombre' => $nombre,
            'edad' => $edad,
            'tamano' => $tamano,
            'servicio' => $servicio,
            'notas' => $notas,
            'foto' => $fotoPath,
            // Asigna el nombre del usuario logeado en la sesión
            'registrado_por' => session('usuario_logeado', 'Cliente Autónomo')
        ];

        // Guardar de vuelta en la sesión
        session(['perros_sistema' => $perros]);

        return redirect()->route('perros.index')->with('success', '¡Mascota ' . $nombre . ' registrada con éxito en el sistema! 🐾');
    }
}
