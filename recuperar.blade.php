<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kanuto - Recuperar Contraseña</title>
    <!-- Tailwind CSS CDN para un acabado premium de alta calidad -->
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

    <div class="w-full max-w-md bg-slate-900/80 backdrop-blur-md border border-slate-800 p-8 rounded-2xl shadow-2xl">
        
        <!-- Logotipo y Encabezado principal -->
        <div class="text-center mb-8">
            <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-amber-500/10 text-amber-400 mb-4 ring-1 ring-amber-500/30">
                <i class="fa-solid fa-key text-3xl"></i>
            </div>
            <h2 class="text-3xl font-extrabold text-white tracking-tight">🔒 RECUPERAR</h2>
            <p class="text-sm text-slate-400 mt-2">Restablece tu acceso rápido al sistema</p>
        </div>

        <!-- ALERTA DE ERROR -->
        @if(session('error'))
            <div class="mb-5 p-4 rounded-xl bg-red-500/10 border border-red-500/30 text-red-200 text-sm flex items-center gap-3">
                <i class="fa-solid fa-triangle-exclamation text-red-400 text-lg"></i>
                <span>{{ session('error') }}</span>
            </div>
        @endif

        <form action="{{ route('password.update') }}" method="POST" class="space-y-5">
            @csrf
            
            <p class="text-xs text-slate-400 leading-relaxed text-center bg-slate-950/50 p-3 rounded-lg border border-slate-800/80">
                Escribe tu nombre de usuario. El sistema restaurará tu contraseña de acceso por defecto de forma segura.
            </p>

            <!-- Entrada de Nombre de Usuario -->
            <div>
                <label for="usuario" class="block text-sm font-medium text-slate-300 mb-2">Nombre de Usuario:</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-500">
                        <i class="fa-solid fa-user-tag"></i>
                    </div>
                    <input type="text" name="usuario" id="usuario" required 
                           placeholder="Escribe tu usuario (Ej: iangonzalez)" 
                           class="w-full pl-10 pr-4 py-3 bg-slate-950 border border-slate-800 rounded-xl text-white placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-amber-500/50 focus:border-amber-500 transition-all duration-200"
                           autofocus autocomplete="off">
                </div>
            </div>

            <!-- Botón de Restablecimiento -->
            <button type="submit" 
                    class="w-full py-3.5 bg-amber-500 hover:bg-amber-400 text-slate-950 font-bold rounded-xl shadow-lg shadow-amber-500/20 active:scale-[0.98] transition-all duration-150 flex items-center justify-center gap-2">
                <i class="fa-solid fa-unlock-keyhole"></i>
                <span>Restablecer Contraseña</span>
            </button>
        </form>

        <!-- Pie de página con enlaces alternativos -->
        <div class="mt-6 pt-5 border-t border-slate-800/80 text-center">
            <a href="{{ route('login') }}" 
               class="inline-block text-cyan-400 hover:text-cyan-300 font-semibold transition-colors duration-200">
                <i class="fa-solid fa-arrow-left text-xs mr-1"></i> Volver al Inicio de Sesión
            </a>
        </div>
    </div>

</body>
</html>