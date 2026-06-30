<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AuthController extends Controller
{
    /**
     * Muestra el formulario de inicio de sesión con resolución defensiva de vistas.
     */
    public function showLogin()
    {
        if (view()->exists('auth.login')) {
            return view('auth.login');
        }
        
        return response("La vista auth.login no existe. Crea el archivo resources/views/auth/login.blade.php");
    }

    /**
     * Muestra el formulario de registro de usuario con resolución defensiva de vistas.
     */
    public function showRegistro()
    {
        if (view()->exists('auth.registro')) {
            return view('auth.registro');
        }

        return response("La vista auth.registro no existe. Crea el archivo resources/views/auth/registro.blade.php");
    }

    /**
     * Muestra la vista de recuperación de contraseña para la sustentación.
     */
    public function showRecuperar()
    {
        if (view()->exists('auth.recuperar')) {
            return view('auth.recuperar');
        }

        return response("La vista auth.recuperar no existe. Crea el archivo resources/views/auth/recuperar.blade.php");
    }

    /**
     * Lógica inteligente para restablecer contraseñas en vivo durante la sustentación.
     */
    public function recuperar(Request $request)
    {
        $usuario = $request->input('usuario');

        // 1. Evitar alterar la cuenta maestra del administrador Ian
        if ($usuario === 'ian') {
            return back()->with('error', 'La cuenta de Administrador (ian) tiene una contraseña maestra fija (1234) por políticas de seguridad.');
        }

        $usuarios = session()->get('usuarios_sistema', []);

        // 2. Si el usuario existe, restablecer su contraseña de forma temporal a "12345"
        if (isset($usuarios[$usuario])) {
            $usuarios[$usuario]['password'] = '12345';
            session(['usuarios_sistema' => $usuarios]);

            return redirect()->route('login')->with('success', '🔑 ¡Éxito! La contraseña de @' . $usuario . ' se ha restablecido a "12345" por seguridad.');
        }

        return back()->with('error', 'El nombre de usuario ingresado no se encuentra registrado en el sistema.');
    }

    /**
     * Lógica de inicio de sesión y redirección según rol.
     */
    public function login(Request $request)
    {
        $usuario = $request->input('usuario');
        $password = $request->input('password');

        // 1. Caso Administrador Ian (Datos estáticos para la sustentación del SENA)
        if ($usuario === 'ian' && $password === '1234') {
            session([
                'usuario_logeado' => 'Ian',
                'user_role' => 'admin'
            ]);
            return redirect()->route('admin.dashboard');
        }

        // 2. Verificar en la base de datos temporal de la sesión (Usuarios registrados)
        $usuarios = session()->get('usuarios_sistema', []);
        
        if (isset($usuarios[$usuario]) && $usuarios[$usuario]['password'] === $password) {
            session([
                'usuario_logeado' => $usuarios[$usuario]['nombre'],
                'user_role' => $usuarios[$usuario]['role']
            ]);

            if ($usuarios[$usuario]['role'] === 'admin') {
                return redirect()->route('admin.dashboard');
            } else {
                return redirect()->route('perros.index');
            }
        }

        return back()->with('error', 'Usuario o contraseña incorrectos.');
    }

    /**
     * Lógica especial para iniciar sesión como Invitado de forma segura y veloz
     */
    public function loginInvitado()
    {
        session([
            'usuario_logeado' => 'Invitado de Prueba',
            'user_role' => 'invitado'
        ]);

        return redirect()->route('perros.index');
    }

    /**
     * Lógica de registro de nuevo usuario con asignación automática de rol.
     */
    public function registro(Request $request)
    {
        $usuario = $request->input('usuario');
        $nombre = $request->input('nombre');
        $password = $request->input('password');
        
        $role = 'cliente'; 

        $usuarios = session()->get('usuarios_sistema', []);

        if (isset($usuarios[$usuario]) || $usuario === 'ian') {
            return back()->with('error', 'El nombre de usuario ya está registrado.');
        }

        $usuarios[$usuario] = [
            'nombre' => $nombre,
            'password' => $password,
            'role' => $role
        ];

        session(['usuarios_sistema' => $usuarios]);

        return redirect()->route('login')->with('success', '¡Registro exitoso! Ahora puedes iniciar sesión.');
    }

    /**
     * Cierre de sesión seguro y limpieza de la sesión activa.
     */
    public function logout()
    {
        session()->forget(['usuario_logeado', 'user_role']);
        return redirect()->route('login')->with('success', 'Sesión cerrada correctamente.');
    }
}