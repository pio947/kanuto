@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-4 mt-5">
        <div class="card shadow">
            <div class="card-header bg-warning text-dark text-center">
                <h4>Recuperar Contraseña</h4>
            </div>
            <div class="card-body">
                @if(session('error')) <div class="alert alert-danger">{{ session('error') }}</div> @endif

                <form action="{{ route('forgot.post') }}" method="POST">
                    @csrf
                    <p class="text-muted small">Escribe tu Gmail registrado y tu nueva contraseña para actualizarla.</p>
                    
                    <div class="mb-3">
                        <label class="form-label">Tu Gmail Registrado</label>
                        <input type="email" name="correo" class="form-control" placeholder="ejemplo@gmail.com" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Nueva Contraseña</label>
                        <input type="password" name="nueva_contrasena" class="form-control" placeholder="Escribe tu nueva clave" required>
                    </div>

                    <button type="submit" class="btn btn-warning w-100 mb-2">Actualizar Contraseña</button>
                    <div class="text-center">
                        <a href="{{ route('login') }}" class="btn btn-light w-100 btn-sm">Volver al Inicio de Sesión</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection