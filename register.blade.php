@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-5 mt-5">
        <div class="card shadow">
            <div class="card-header bg-success text-white text-center">
                <h4>Crear Cuenta - Kanuto</h4>
            </div>
            <div class="card-body">
                @if(session('error')) <div class="alert alert-danger">{{ session('error') }}</div> @endif

                <form action="{{ route('register.post') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Nombre Completo</label>
                        <input type="text" name="nombre" class="form-control" placeholder="Tu nombre y apellido" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Gmail / Correo Electrónico</label>
                        <input type="email" name="correo" class="form-control" placeholder="ejemplo@gmail.com" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Contraseña</label>
                        <input type="password" name="contrasena" class="form-control" placeholder="Crea una contraseña" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Tipo de Usuario (Rol)</label>
                        <select name="rol" class="form-select">
                            <option value="cliente">Cliente (Dueño de Mascota)</option>
                            <option value="admin">Administrador (Kanuto Team)</option>
                        </select>
                    </div>

                    <button type="submit" class="btn btn-success w-100 mb-2">Registrarme</button>
                    <div class="text-center">
                        <a href="{{ route('login') }}" class="small">¿Ya tienes cuenta? Inicia sesión</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection