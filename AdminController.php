<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function index(Request $request)
    {
        // 1. Obtener todos los perros guardados en la sesión
        $perros = session()->get('perros_temporal', []);

        // 2. Capturar los filtros que vienen de la vista (si existen)
        $buscar = $request->input('buscar');
        $filtroTamano = $request->input('tamano');

        // 3. Aplicar los filtros sobre el arreglo en memoria
        if (!empty($buscar) || !empty($filtroTamano)) {
            $perros = array_filter($perros, function($perro) use ($buscar, $filtroTamano) {
                $cumpleNombre = true;
                $cumpleTamano = true;

                // Filtrar por nombre (sin importar mayúsculas/minúsculas)
                if (!empty($buscar)) {
                    $cumpleNombre = stripos($perro['nombre'], $buscar) !== false;
                }

                // Filtrar por tamaño exacto
                if (!empty($filtroTamano)) {
                    $cumpleTamano = $perro['tamano'] === $filtroTamano;
                }

                // El perro pasa el filtro si cumple ambas condiciones
                return $cumpleNombre && $cumpleTamano;
            });
        }

        // 4. Retornar la vista de admin con los perros ya filtrados
        return view('admin.dashboard', compact('perros', 'buscar', 'filtroTamano'));
    }
}