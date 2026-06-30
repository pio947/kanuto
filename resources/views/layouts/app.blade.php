<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kanuto - Guardería y Paseos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
</head>
<body class="bg-light">

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold" href="#">🐶 Kanuto</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center">
                    @if(session()->has('usuario_logeado'))
                        <li class="nav-item"><a class="nav-link" href="{{ route('perros.index') }}">Inicio</a></li>
                        
                        @if(session('usuario_logeado.rol') == 'admin')
                            <li class="nav-item"><a class="nav-link" href="{{ route('perros.create') }}">Registrar Perro</a></li>
                        @endif

                        <li class="nav-item ms-lg-3 my-2 my-lg-0">
                            <span class="text-white bg-secondary px-2 py-1 rounded d-inline-block">
                                👤 {{ session('usuario_logeado.nombre') }} 
                                <strong class="badge bg-warning text-dark text-uppercase ms-1">
                                    [{{ session('usuario_logeado.rol') }}]
                                </strong>
                            </span>
                        </li>

                        <li class="nav-item ms-lg-2">
                            <a class="btn btn-danger btn-sm w-100" href="{{ route('logout') }}">Cerrar Sesión</a>
                        </li>
                    @else
                        <li class="nav-item"><a class="nav-link" href="{{ route('login') }}">Iniciar Sesión</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('register') }}">Crear Cuenta</a></li>
                    @endif
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        @yield('content')
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>
</html>