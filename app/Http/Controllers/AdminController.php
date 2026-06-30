<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AdminController extends Controller
{
    /**
     * Muestra el panel de administración con el buscador por filtros (Nombre o Tamaño)
     */
    public function index(Request $request)
    {
        // 1. Obtener todos los perros guardados en la sesión temporal
        $perros = session()->get('perros_temporal', []);

        // 2. Capturar lo que el admin escribió en el buscador
        $buscar = $request->input('buscar');
        $filtroTamano = $request->input('tamano');

        // 3. Aplicar el filtro "O" sobre el arreglo en memoria
        if (!empty($buscar) || !empty($filtroTamano)) {
            $perros = array_filter($perros, function($perro) use ($buscar, $filtroTamano) {
                
                // Verifica si el nombre coincide (sin importar mayúsculas o minúsculas)
                $cumpleNombre = !empty($buscar) && (stripos($perro['nombre'], $buscar) !== false);
                
                // Verifica si el tamaño coincide exactamente
                $cumpleTamano = !empty($filtroTamano) && ($perro['tamano'] === $filtroTamano);

                // Si se usaron ambos filtros, se muestran los que cumplan uno O el otro
                if (!empty($buscar) && !empty($filtroTamano)) {
                    return $cumpleNombre || $cumpleTamano;
                }

                // Si solo se usó un filtro, se devuelve el que esté activo
                return $cumpleNombre || $cumpleTamano;
            });
        }

        // 4. Retornar la vista 'dashboard' dentro de la carpeta 'admin'
        return view('admin.dashboard', compact('perros', 'buscar', 'filtroTamano'));
    }

    /**
     * Cierra la sesión, limpia los datos temporales de los perros y redirige
     */
    public function logout()
    {
        // Limpia por completo el arreglo de perros en la sesión
        session()->forget('perros_temporal');
        
        // Redirige al formulario de registro con un mensaje de éxito
        return redirect('/perros')->with('success', '👋 Sesión cerrada y datos temporales limpiados.');
    }
}