@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3 mt-4">
    <h2>Listado de Perros Agendados</h2>
    @if(session('usuario_logeado.rol') == 'cliente')
        <a href="{{ route('perros.create') }}" class="btn btn-success">➕ Registrar mi Perro</a>
    @endif
</div>

@if(session('success')) <div class="alert alert-success shadow-sm">{{ session('success') }}</div> @endif
@if(session('error')) <div class="alert alert-danger shadow-sm">{{ session('error') }}</div> @endif

<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table table-striped align-middle mb-0">
            <thead class="table-dark">
                <tr>
                    <th>Foto</th>
                    <th>Nombre</th>
                    <th>Edad</th>
                    <th>Tamaño</th>
                    <th>Servicio</th>
                    <th>Notas</th>
                    @if(session('usuario_logeado.rol') == 'admin')
                        <th>Acciones (Admin)</th>
                    @endif
                </tr>
            </thead>
            <tbody>
                @forelse($perros as $perro)
                <tr>
                    <td>
                        @if(isset($perro['foto']) && $perro['foto'] != 'default.jpg')
                            <img src="{{ asset('uploads/' . $perro['foto']) }}" alt="Foto de {{ $perro['nombre'] }}" class="rounded shadow-sm" style="width: 60px; height: 60px; object-fit: cover; border: 2px solid #dee2e6;">
                        @else
                            <span style="font-size: 2.2rem;">🐶</span>
                        @endif
                    </td>
                    <td class="fw-bold text-dark">🐾 {{ $perro['nombre'] }}</td>
                    <td>{{ $perro['edad'] }} años</td>
                    <td><span class="badge bg-info text-dark">{{ $perro['tamano'] }}</span></td>
                    <td><span class="badge bg-success">{{ $perro['servicio'] }}</span></td>
                    <td class="text-muted small">{{ $perro['notas'] ?? 'Ninguna' }}</td>
                    
                    @if(session('usuario_logeado.rol') == 'admin')
                    <td>
                        <form action="{{ route('perros.destroy', $perro['id']) }}" method="POST" onsubmit="return confirm('¿Eliminar este perro del sistema?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm shadow-sm">Eliminar</button>
                        </form>
                    </td>
                    @endif
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center text-muted py-4">No hay perros registrados en este momento.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection