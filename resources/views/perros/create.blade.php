@extends('layouts.app')

@section('content')
<div class="card shadow mt-4">
    <div class="card-header bg-success text-white">
        <h3>🐶 Registrar mi Mascota en Kanuto (Módulo Clientes)</h3>
    </div>
    <div class="card-body">
        <form action="{{ route('perros.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Nombre del Perro</label>
                    <input type="text" name="nombre" class="form-control" required placeholder="Ej: Toby">
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Edad (Anos)</label>
                    <input type="number" name="edad" class="form-control" required placeholder="Ej: 3">
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Tamaño</label>
                    <select name="tamano" class="form-select" required>
                        <option value="Mini">Mini (Menos de 5kg)</option>
                        <option value="Pequeño">Pequeño (5-10kg)</option>
                        <option value="Mediano">Mediano (11-25kg)</option>
                        <option value="Grande">Grande (Más de 25kg)</option>
                    </select>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Servicio Solicitado</label>
                    <select name="servicio" class="form-select" required>
                        <option value="Guardería Diaria">Guardería Diaria</option>
                        <option value="Paseo de 1 Hora">Paseo de 1 Hora</option>
                        <option value="Paseo Premium">Paseo Premium</option>
                    </select>
                </div>

                <div class="col-md-12 mb-3">
                    <label class="form-label">Foto del Perrito</label>
                    <input type="file" name="foto" class="form-control" accept="image/*" required>
                </div>

                <div class="col-12 mb-3">
                    <label class="form-label">Notas Especiales</label>
                    <textarea name="notas" class="form-control" rows="3" placeholder="Ej: Es alérgico al pollo..."></textarea>
                </div>
            </div>

            <button type="submit" class="btn btn-success">Enviar Registro a Kanuto</button>
            <a href="{{ route('perros.index') }}" class="btn btn-secondary">Ver Listado</a>
        </form>
    </div>
</div>
@endsection