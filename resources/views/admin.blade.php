<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kanuto - Panel de Administración</title>
</head>
<body style="margin: 0; font-family: sans-serif; background-color: #f4f6f9; color: #333;">

    <div style="background: #212529; padding: 15px 20px; color: white; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
        <div style="display: flex; align-items: center; gap: 10px;">
            <span style="font-size: 18px;">⚡</span>
            <strong style="font-size: 16px; letter-spacing: 0.5px;">KANUTO ADMIN</strong>
            <span style="color: #6c757d; margin: 0 10px;">|</span>
            <span>Bienvenido: <strong style="color: #ffc107;">{{ session('usuario_logeado') }}</strong></span>
            <span style="background: #dc3545; color: white; padding: 3px 10px; border-radius: 12px; font-size: 11px; font-weight: bold; text-transform: uppercase; letter-spacing: 1px;">
                🛡️ {{ session('user_role') }}
            </span>
        </div>
        <div>
            <a href="{{ route('logout') }}" style="color: #ffc107; text-decoration: none; font-weight: bold; font-size: 14px; border: 1px solid #ffc107; padding: 6px 12px; border-radius: 4px; background: transparent; transition: 0.3s;">
                Salir del Panel 🚪
            </a>
        </div>
    </div>

    <div style="max-width: 1000px; margin: 30px auto; padding: 20px;">

        <div style="margin-bottom: 25px;">
            <h2 style="color: #2c3e50; margin: 0;">📋 Panel General de Control</h2>
            <p style="color: #6c757d; margin: 5px 0 0 0;">Visualiza, filtra y busca en tiempo real todas las mascotas registradas en la plataforma.</p>
        </div>

        <div style="background: white; padding: 20px; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); margin-bottom: 30px;">
            <h4 style="margin-top: 0; color: #495057; border-bottom: 1px solid #dee2e6; padding-bottom: 8px; margin-bottom: 15px;">🔍 Filtrar Búsqueda</h4>
            
            <form action="{{ route('admin.index') }}" method="GET" style="display: flex; flex-wrap: wrap; gap: 15px; align-items: flex-end;">
                
                <div style="flex: 1; min-width: 200px;">
                    <label style="display: block; font-size: 13px; font-weight: bold; margin-bottom: 5px; color: #495057;">Buscar por nombre:</label>
                    <input type="text" name="buscar" value="{{ request('buscar') }}" placeholder="Ej: Lucas..." style="width: 100%; padding: 8px; border: 1px solid #ced4da; border-radius: 4px; box-sizing: border-box;">
                </div>

                <div style="width: 180px;">
                    <label style="display: block; font-size: 13px; font-weight: bold; margin-