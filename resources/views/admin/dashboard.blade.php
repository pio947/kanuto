<div class="container" style="padding: 20px; font-family: sans-serif;">
    <h2>🛡️ Panel de Administración - Buscador de Kanuto</h2>

    <form action="{{ url('/admin') }}" method="GET" style="margin-bottom: 20px; display: flex; gap: 10px; align-items: center;">
        
        <input type="text" name="buscar" value="{{ $buscar }}" placeholder="Buscar por nombre..." 
               style="padding: 8px; width: 250px; border: 1px solid #ccc; border-radius: 4px;">

        <select name="tamano" style="padding: 8px; border: 1px solid #ccc; border-radius: 4px;">
            <option value="">-- Todos los tamaños --</option>
            <option value="Pequeño" {{ $filtroTamano == 'Pequeño' ? 'selected' : '' }}>Pequeño</option>
            <option value="Mediano" {{ $filtroTamano == 'Mediano' ? 'selected' : '' }}>Mediano</option>
            <option value="Grande" {{ $filtroTamano == 'Grande' ? 'selected' : '' }}>Grande</option>
        </select>

        <button type="submit" style="padding: 8px 15px; background-color: #28a745; color: white; border: none; border-radius: 4px; cursor: pointer;">
            🔍 Filtrar
        </button>

        @if(!empty($buscar) || !empty($filtroTamano))
            <a href="{{ url('/admin') }}" style="padding: 8px 15px; background-color: #dc3545; color: white; text-decoration: none; border-radius: 4px; font-size: 14px;">
                ❌ Limpiar Filtros
            </a>
        @endif
    </form>

    <hr>

    <h3>Resultados de Mascotas:</h3>
    @if(count($perros) > 0)
        <table border="1" cellpadding="10" cellspacing="0" style="width: 100%; border-collapse: collapse; text-align: left;">
            <thead style="background-color: #f2f2f2;">
                <tr>
                    <th>Nombre</th>
                    <th>Edad</th>
                    <th>Tamaño</th>
                    <th>Servicio</th>
                    <th>Notas</th>
                </tr>
            </thead>
            <tbody>
                @foreach($perros as $perro)
                    <tr>
                        <td><strong>{{ $perro['nombre'] }}</strong></td>
                        <td>{{ $perro['edad'] }} años</td>
                        <td><span style="background-color: #e9ecef; padding: 3px 8px; border-radius: 10px;">{{ $perro['tamano'] }}</span></td>
                        <td>{{ $perro['servicio'] }}</td>
                        <td>{{ $perro['notas'] ?? 'Sin observaciones' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <p style="color: #666; font-style: italic;">No se encontraron perros que coincidan con la búsqueda.</p>
    @endif
</div>