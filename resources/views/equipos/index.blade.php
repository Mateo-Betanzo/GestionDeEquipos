<!DOCTYPE html>

<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestión de Equipos</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

    <form action="{{ route('equipos.store') }}" method="POST" class="form-container">
        @csrf
        <h1>Registro de Equipos</h1>

        <div class="form-input-container">
            <label for="nombre">Nombre:</label>
            <input type="text" name="nombre" id="nombre" required>
        </div>

        <div class="form-input-container">
            <label for="numero_serie">Número de Serie:</label>
            <input type="text" name="numero_serie" id="numero_serie" required>
        </div>

        <div class="form-input-container">
            <label for="descripcion">Descripción:</label>
            <textarea name="descripcion" id="descripcion"></textarea>
        </div>

        <button type="submit" class="form-btn-submit">Guardar Equipo</button>
    </form>

    <div class="equipos-list">
        <h2>Listado de Hardware</h2>

        @forelse ($equipos as $equipo)

            <div>
                <strong>Nombre:</strong> {{ $equipo->nombre }} <br>
                <strong>Número de Serie:</strong> {{ $equipo->numero_serie }} <br>
                <strong>Descripción:</strong> {{ $equipo->descripcion }}
            </div>

        @empty

            <p>No hay equipos registrados en el sistema.</p>

        @endforelse
    </div>
    
</body>
</html>
