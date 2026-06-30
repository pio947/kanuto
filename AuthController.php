<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AuthController extends Controller
{
    // Obtener usuarios de la sesión (o crear un admin por defecto si está vacía)
    private function getUsuarios() {
        $usuarios = session()->get('usuarios', []);
        if (empty($usuarios)) {
            // Un usuario administrador por defecto para pruebas
            $usuarios['admin@kanuto.com'] = [
                'nombre' => 'Ian Administrador',
                'correo' => 'admin@kanuto.com',
                'contrasena' => '123456',
                'rol' => 'admin'
            ];
            session()->put('usuarios', $usuarios);
        }
        return $usuarios;
    }

    // --- FORMULARIOS ---
    public function showLogin() { 
        return view('auth.login'); 
    }
    
    public function showRegister() { 
        return view('auth.register'); 
    }
    
    public function showForgot() { 
        return view('auth.forgot'); 
    }

    // --- LÓGICA DE INICIO DE SESIÓN ---
    public function login(Request $request) {
        $usuarios = $this->getUsuarios();
        $correo = $request->input('correo');
        $contrasena = $request->input('contrasena');

        if (isset($usuarios[$correo]) && $usuarios[$correo]['contrasena'] === $contrasena) {
            // Guardar el usuario logueado en la sesión activa
            session()->put('usuario_logeado', $usuarios[$correo]);
            // Redirige a la raíz (donde está el listado de perros)
            return redirect()->route('perros.index')->with('success', '¡Bienvenido a Kanuto!');
        }

        return back()->with('error', 'Credenciales incorrectas.');
    }

    // --- LÓGICA DE REGISTRO (CREACIÓN DE CUENTA) ---
    public function register(Request $request) {
        $usuarios = $this->getUsuarios();
        $correo = $request->input('correo');

        if (isset($usuarios[$correo])) {
            return back()->with('error', 'El correo ya está registrado.');
        }

        // Guardar el nuevo usuario con el rol seleccionado
        $usuarios[$correo] = [
            'nombre' => $request->input('nombre'),
            'correo' => $correo,
            'contrasena' => $request->input('contrasena'),
            'rol' => $request->input('rol', 'cliente')
        ];

        session()->put('usuarios', $usuarios);
        
        // Redirige de inmediato al login con mensaje de éxito
        return redirect()->route('login')->with('success', 'Cuenta creada con éxito. Ya puedes iniciar sesión.');
    }

    // --- LÓGICA DE RECUPERACIÓN DE CONTRASEÑA ---
    public function forgot(Request $request) {
        $usuarios = $this->getUsuarios();
        $correo = $request->input('correo');

        if (isset($usuarios[$correo])) {
            $usuarios[$correo]['contrasena'] = $request->input('nueva_contrasena');
            session()->put('usuarios', $usuarios);
            return redirect()->route('login')->with('success', 'Contraseña restablecida con éxito.');
        }

        return back()->with('error', 'El correo no se encuentra registrado.');
    }

    // --- CERRAR SESIÓN ---
    public function logout() {
        session()->forget('usuario_logeado');
        return redirect()->route('login')->with('success', 'Sesión cerrada.');
    }
}