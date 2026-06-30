<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kanuto - Iniciar Sesión</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap');
        body {
            font-family: 'Poppins', sans-serif;
            background: radial-gradient(circle at top right, #1e293b 0%, #0f172a 100%);
        }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center p-4">

    <div class="w-full max-w-md bg-slate-900/80 backdrop-blur-md border border-slate-800 p-8 rounded-2xl shadow-2xl transition-all duration-300 hover:shadow-cyan-950/20">
        
        <!-- Icono de Huella -->
        <div class="text-center mb-6">
            <div class="inline-flex items-center justify-center w-32 h-32 rounded-full overflow-hidden mb-4 bg-emerald-500/10 border border-emerald-500/20 shadow-lg shadow-emerald-500/10 text-emerald-500">
                <i class="fa-solid fa-paw text-6xl"></i>
            </div>
            <h2 class="text-2xl font-extrabold text-white tracking-tight">INICIAR SESIÓN</h2>
            <p class="text-sm text-slate-400 mt-1">Acceso seguro a Kanuto</p>
        </div>

        <!-- ALERTA DE ERROR -->
        @if(session('error'))
            <div class="mb-5 p-4 rounded-xl bg-red-500/10 border border-red-500/30 text-red-200 text-sm flex items-center gap-3">
                <i class="fa-solid fa-triangle-exclamation text-red-400 text-lg"></i>
                <span>{{ session('error') }}</span>
            </div>
        @endif

        <!-- ALERTA DE ÉXITO -->
        @if(session('success'))
            <div class="mb-5 p-4 rounded-xl bg-emerald-500/10 border border-emerald-500/30 text-emerald-200 text-sm flex items-center gap-3">
                <i class="fa-solid fa-circle-check text-emerald-400 text-lg"></i>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        <!-- Formulario -->
        <form action="{{ route('login.proceder') }}" method="POST" class="space-y-4">
            @csrf
            
            <!-- Nombre de Usuario -->
            <div>
                <label for="usuario" class="block text-sm font-medium text-slate-300 mb-2">Nombre:</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-500">
                        <i class="fa-solid fa-user"></i>
                    </div>
                    <input type="text" name="usuario" id="usuario" required 
                           placeholder="Ej: iangonzalez" 
                           class="w-full pl-10 pr-4 py-3 bg-slate-950 border border-slate-800 rounded-xl text-white placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-cyan-500/50 focus:border-cyan-500 transition-all duration-200"
                           autofocus autocomplete="off">
                </div>
            </div>

            <!-- Contraseña -->
            <div>
                <div class="flex justify-between items-center mb-2">
                    <label for="password" class="block text-sm font-medium text-slate-300">Contraseña:</label>
                    <a href="{{ route('password.request') }}" class="text-xs text-cyan-400 hover:text-cyan-300 hover:underline transition-colors duration-200">
                        ¿Olvidaste tu contraseña?
                    </a>
                </div>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-500">
                        <i class="fa-solid fa-lock"></i>
                    </div>
                    <input type="password" name="password" id="password" required 
                           placeholder="••••••••" 
                           class="w-full pl-10 pr-4 py-3 bg-slate-950 border border-slate-800 rounded-xl text-white placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-cyan-500/50 focus:border-cyan-500 transition-all duration-200">
                </div>
            </div>

            <!-- Botón Ingresar -->
            <button type="submit" 
                    class="w-full py-3.5 bg-cyan-500 hover:bg-cyan-400 text-slate-950 font-bold rounded-xl shadow-lg shadow-cyan-500/20 active:scale-[0.98] transition-all duration-150 flex items-center justify-center gap-2">
                <span>Ingresar al Sistema</span>
                <i class="fa-solid fa-arrow-right"></i>
            </button>

            <!-- Separador -->
            <div class="relative flex py-2 items-center">
                <div class="flex-grow border-t border-slate-800/80"></div>
                <span class="flex-shrink mx-4 text-slate-500 text-xs uppercase font-semibold">Ó</span>
                <div class="flex-grow border-t border-slate-800/80"></div>
            </div>

            <!-- Botón Invitado -->
            <a href="{{ route('login.invitado') }}" 
               class="w-full py-3.5 bg-slate-950 hover:bg-slate-900 border border-slate-800 hover:border-slate-700 text-slate-300 hover:text-white font-bold rounded-xl active:scale-[0.98] transition-all duration-150 flex items-center justify-center gap-2">
                <i class="fa-solid fa-eye text-cyan-400"></i>
                <span>Explorar como Invitado</span>
            </a>
        </form>

        <!-- Pie -->
        <div class="mt-6 pt-5 border-t border-slate-800/80 text-center">
            <p class="text-sm text-slate-400">¿No tienes una cuenta aún?</p>
            <a href="{{ url('/registro') }}" 
               class="inline-block mt-2 text-emerald-400 hover:text-emerald-300 font-semibold transition-colors duration-200 hover:underline">
                Regístrate aquí <i class="fa-solid fa-angle-right text-xs ml-0.5"></i>
            </a>
        </div>
    </div>

</body>
</html>