<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PerroController extends Controller
{
    /**
     * Muestra el formulario para registrar el perro y la lista temporal.
     * Protegido con una simulación de login por sesión.
     */
    public function index()
    {
        // Si no existe la variable 'usuario_logeado' en la sesión...
        if (!session()->has('usuario_logeado')) {
            // CORREGIDO: Redirección por URL de texto para evitar el error 500
            return redirect('/login')->with('error', 'Debes iniciar sesión primero.');
        }

        // Si sí está logueado, recupera los perros de la memoria temporal
        $perros = session()->get('perros_temporal', []);
        
        return view('registrar_perro', compact('perros'));
    }

    /**
     * Procesa el formulario, asigna el rol de forma automática en el fondo
     * y guarda el perro en la sesión temporal.
     */
    public function store(Request $request)
    {
        // 1. Validar los datos de la mascota que vienen del formulario
        $request->validate([
            'nombre' => 'required|string|max:255',
            'edad' => 'required|integer|min:0',
            'tamano' => 'required|string',
            'servicio' => 'required|string',
            'notas' => 'nullable|string',
        ]);

        // 2. Reconocer el rol automáticamente (Simulado de la sesión)
        // Si no hay un rol guardado, por defecto le asigna 'cliente'
        $rolSimulado = session('user_role', 'cliente'); 

        // 3. Estructurar el arreglo del nuevo perro
        $nuevoPerro = [
            'nombre' => $request->nombre,
            'edad' => $request->edad,
            'tamano' => $request->tamano,
            'servicio' => $request->servicio,
            'notas' => $request->notas,
            'registrado_por' => $rolSimulado // Se le estampa el rol automáticamente en el backend
        ];

        // 4. Guardar en el arreglo temporal de la sesión
        $perros = session()->get('perros_sistema', []);
        $perros[] = $nuevoPerro;
        session()->put('perros_temporal', $perros);

        // 5. Redireccionar de vuelta al formulario con mensaje de éxito
        return redirect()->back()
            ->with('success', "🐶 ¡Tu mascota {$request->nombre} fue registrada con éxito en Kanuto!");
    }
}