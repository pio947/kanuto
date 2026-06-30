<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kanuto - Registrarse</title>
    <!-- Tailwind CSS CDN para un acabado de alta gama -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap');
        body {
            font-family: 'Poppins', sans-serif;
            background: radial-gradient(circle at top right, #064e3b 0%, #0f172a 100%);
        }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center p-4">

    <div class="w-full max-w-md bg-slate-900/80 backdrop-blur-md border border-slate-800 p-8 rounded-2xl shadow-2xl">
        
        <!-- Icono de Huella -->
        <div class="text-center mb-8">
            <div class="inline-flex items-center justify-center w-32 h-32 rounded-full overflow-hidden mb-4 bg-emerald-500/10 border border-emerald-500/20 shadow-lg shadow-emerald-500/10 text-emerald-500">
                <i class="fa-solid fa-paw text-6xl"></i>
            </div>
            <h2 class="text-3xl font-extrabold text-white tracking-tight">📝 REGISTRO</h2>
            <p class="text-sm text-slate-400 mt-2">Crea tu cuenta de acceso rápido a Kanuto</p>
        </div>

        <!-- MANEJO DE ALERTAS DE ERROR -->
        @if(session('error'))
            <div class="mb-5 p-4 rounded-xl bg-red-500/10 border border-red-500/30 text-red-200 text-sm flex items-center gap-3">
                <i class="fa-solid fa-triangle-exclamation text-red-400 text-lg"></i>
                <span>{{ session('error') }}</span>
            </div>
        @endif

        <form action="{{ route('registro.proceder') }}" method="POST" class="space-y-5">
            @csrf
            
            <!-- Campo: Nombre Completo -->
            <div>
                <label for="nombre" class="block text-sm font-medium text-slate-300 mb-2">Nombre Completo:</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-500">
                        <i class="fa-solid fa-id-card"></i>
                    </div>
                    <input type="text" name="nombre" id="nombre" required 
                           placeholder="Ej: Ian González" 
                           class="w-full pl-10 pr-4 py-3 bg-slate-950 border border-slate-800 rounded-xl text-white placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/50 focus:border-emerald-500 transition-all duration-200"
                           autofocus autocomplete="off">
                </div>
            </div>

            <!-- Campo: Nombre de Usuario -->
            <div>
                <label for="usuario" class="block text-sm font-medium text-slate-300 mb-2">Nombre de Usuario:</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-500">
                        <i class="fa-solid fa-user-tag"></i>
                    </div>
                    <input type="text" name="usuario" id="usuario" required 
                           placeholder="Ej: iangonzalez" 
                           class="w-full pl-10 pr-4 py-3 bg-slate-950 border border-slate-800 rounded-xl text-white placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/50 focus:border-emerald-500 transition-all duration-200"
                           autocomplete="off">
                </div>
            </div>

            <!-- Campo: Contraseña -->
            <div>
                <label for="password" class="block text-sm font-medium text-slate-300 mb-2">Contraseña:</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-500">
                        <i class="fa-solid fa-lock"></i>
                    </div>
                    <input type="password" name="password" id="password" required 
                           placeholder="••••••••" 
                           class="w-full pl-10 pr-4 py-3 bg-slate-950 border border-slate-800 rounded-xl text-white placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/50 focus:border-emerald-500 transition-all duration-200">
                </div>
            </div>

            <!-- Botón de Registro -->
            <button type="submit" 
                    class="w-full py-3.5 bg-emerald-500 hover:bg-emerald-400 text-slate-950 font-bold rounded-xl shadow-lg shadow-emerald-500/20 active:scale-[0.98] transition-all duration-150 flex items-center justify-center gap-2">
                <i class="fa-solid fa-paw"></i>
                <span>Crear Cuenta de Acceso</span>
            </button>
        </form>

        <!-- Pie de página con enlaces alternativos -->
        <div class="mt-6 pt-5 border-t border-slate-800/80 text-center">
            <p class="text-sm text-slate-400">
                ¿Ya tienes una cuenta? 
                <a href="{{ route('login') }}" 
                   class="inline-block text-emerald-400 hover:text-emerald-300 font-semibold transition-colors duration-200 ml-1">
                    Inicia sesión aquí
                </a>
            </p>
        </div>
    </div>

</body>
</html>