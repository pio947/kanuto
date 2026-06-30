<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kanuto - Gestión de Mascotas</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap');
        body { font-family: 'Poppins', sans-serif; background: #f1f5f9; }
        .paw-icon { color: #10b981; }
    </style>
</head>
<body class="p-4 md:p-8">

    <div class="max-w-6xl mx-auto">
        <!-- Encabezado -->
        <div class="flex items-center justify-between mb-8 bg-white p-6 rounded-2xl shadow-sm border border-slate-200">
            <div>
                <h1 class="text-3xl font-bold text-slate-800">Sistema Kanuto</h1>
                <p class="text-slate-500">Gestión de Reservas y Servicios</p>
            </div>
            <div class="text-right">
                <span class="block font-bold text-emerald-600 uppercase text-sm">Sesión: {{ session('user_role', 'Invitado') }}</span>
                <a href="{{ route('logout') }}" class="text-xs text-red-500 hover:underline">Cerrar Sesión</a>
            </div>
        </div>

        <!-- Tabla de Reservas -->
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6 overflow-x-auto mb-10">
            <h2 class="text-xl font-bold mb-4 flex items-center gap-2">
                <i class="fa-solid fa-paw paw-icon"></i> Reservas Actuales
            </h2>
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="text-slate-500 text-sm uppercase tracking-wider border-b border-slate-200">
                        <th class="py-3">Mascota</th>
                        <th class="py-3">Servicio</th>
                        <th class="py-3">Dueño</th>
                        @if(session('user_role') === 'admin')
                            <th class="py-3 text-center">Acción (Admin)</th>
                        @endif
                    </tr>
                </thead>
                <tbody>
                    @forelse($perros as $perro)
                        <tr class="border-b border-slate-50 hover:bg-slate-50 transition">
                            <td class="py-4 font-semibold text-slate-800">{{ $perro['nombre'] }}</td>
                            <td class="py-4"><span class="bg-emerald-100 text-emerald-700 px-3 py-1 rounded-full text-xs">{{ $perro['servicio'] }}</span></td>
                            <td class="py-4 text-slate-600 text-sm">{{ $perro['registrado_por'] }}</td>
                            @if(session('user_role') === 'admin')
                                <td class="py-4 text-center">
                                    <button onclick="generarFactura('{{ $perro['nombre'] }}', '{{ $perro['servicio'] }}', '{{ $perro['registrado_por'] }}')" 
                                            class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-1.5 rounded-lg text-xs transition">
                                        <i class="fa-solid fa-file-pdf mr-1"></i> Facturar
                                    </button>
                                </td>
                            @endif
                        </tr>
                    @empty
                        <tr><td colspan="4" class="py-10 text-center text-slate-400">No hay reservas registradas.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Formulario (Visible para Admin y Clientes) -->
        @php
            $role = session('user_role', 'invitado');
        @endphp

        @if($role === 'admin' || $role === 'cliente')
            <div class="bg-slate-900 text-white rounded-2xl p-8 max-w-lg mx-auto shadow-xl">
                <h3 class="text-xl font-bold mb-6 text-center">Registrar Nueva Mascota</h3>
                <form action="{{ route('perros.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    <input type="text" name="nombre" placeholder="Nombre de la mascota" required class="w-full p-3 rounded-xl bg-slate-800 border border-slate-700 focus:ring-2 focus:ring-emerald-500 outline-none">
                    <input type="number" name="edad" placeholder="Edad" required class="w-full p-3 rounded-xl bg-slate-800 border border-slate-700 focus:ring-2 focus:ring-emerald-500 outline-none">
                    <select name="tamano" class="w-full p-3 rounded-xl bg-slate-800 border border-slate-700">
                        <option value="Pequeño">Pequeño</option>
                        <option value="Mediano">Mediano</option>
                        <option value="Grande">Grande</option>
                    </select>
                    <input type="text" name="servicio" placeholder="Servicio (Ej: Guardería)" required class="w-full p-3 rounded-xl bg-slate-800 border border-slate-700">
                    <button type="submit" class="w-full py-3 bg-emerald-500 hover:bg-emerald-600 rounded-xl font-bold transition">Registrar Mascota</button>
                </form>
            </div>
        @else
            <div class="bg-amber-100 border-l-4 border-amber-500 p-4 rounded-r-lg max-w-lg mx-auto text-amber-800 text-center">
                <i class="fa-solid fa-circle-info mr-2"></i> Estás en modo invitado. Regístrate para realizar reservas y registros.
            </div>
        @endif
    </div>

    <!-- Botón WhatsApp -->
    <a href="https://wa.me/573133098428?text=Hola,%20deseo%20realizar%20una%20reserva%20en%20Kanuto" 
       target="_blank" class="fixed bottom-8 right-8 bg-green-500 hover:bg-green-600 text-white p-4 rounded-full shadow-2xl z-50 transition hover:scale-110">
        <i class="fa-brands fa-whatsapp text-3xl"></i>
    </a>

    <script>
        function generarFactura(nombre, servicio, cliente) {
            const v = window.open('', '_blank', 'width=400,height=500');
            v.document.write(`
                <html><head><title>Factura Kanuto</title>
                <style>body{font-family:sans-serif;padding:20px;text-align:center;} .ticket{border:1px solid #ccc;padding:20px;}</style>
                </head><body>
                <div class="ticket"><h2>KANUTO</h2><p>Factura de Servicio</p>
                <p>Cliente: ${cliente}</p><p>Mascota: ${nombre}</p><p>Servicio: ${servicio}</p>
                <hr><p><strong>Total: $50.000 COP</strong></p>
                <button onclick="window.print()">Imprimir PDF</button></div></body></html>
            `);
        }
    </script>
</body>
</html>