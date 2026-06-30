@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3 mt-4">
    <h2>Listado de Perros en Guardería y Paseos</h2>
    @if(session('usuario_logeado.rol') == 'admin')
        <a href="{{ route('perros.create') }}" class="btn btn-primary">➕ Registrar Nuevo Perro</a>
    @endif
</div>

@if(session('success'))
    <div class="alert alert-success shadow-sm">{{ session('success') }}</div>
@endif
@if(session('error'))
    <div class="alert alert-danger shadow-sm">{{ session('error') }}</div>
@endif

<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table table-striped align-middle mb-0">
            <thead class="table-dark">
                <tr>
                    <th>Nombre</th>
                    <th>Edad</th>
                    <th>Tamaño</th>
                    <th>Servicio</th>
                    <th>Notas Especiales</th>
                    @if(session('usuario_logeado.rol') == 'admin')
                        <th>Acciones</th>
                    @endif
                </tr>
            </thead>
            <tbody>
                @forelse($perros as $perro)
                <tr>
                    <td class="fw-bold text-secondary">🐶 {{ $perro['nombre'] }}</td>
                    <td>{{ $perro['edad'] }} años</td>
                    <td><span class="badge bg-info text-dark">{{ $perro['tamano'] }}</span></td>
                    <td><span class="badge bg-success">{{ $perro['servicio'] }}</span></td>
                    <td class="text-muted">{{ $perro['notas'] ?? 'Ninguna' }}</td>
                    
                    @if(session('usuario_logeado.rol') == 'admin')
                    <td>
                        <form action="{{ route('perros.destroy', $perro['id']) }}" method="POST" onsubmit="return confirm('¿Seguro que deseas eliminar este registro de Kanuto?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm">Eliminar</button>
                        </form>
                    </td>
                    @endif
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center text-muted py-4">No hay perros agendados en esta sesión.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection