<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestión de Equipos</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

    <form
        action="{{ route('equipos.store') }}"
        method="POST"
        enctype="multipart/form-data"
        class="form-container"
    >

        @csrf

        <h1>Registro de Equipos</h1>

        <div class="form-input-container">
            <label for="nombre">Nombre:</label>
            <input
                type="text"
                name="nombre"
                id="nombre"
                required
            >
        </div>

        <div class="form-input-container">
            <label for="numero_serie">Número de Serie:</label>
            <input
                type="text"
                name="numero_serie"
                id="numero_serie"
                required
            >
        </div>

        <div class="form-input-container">
            <label for="descripcion">Descripción:</label>
            <textarea
                name="descripcion"
                id="descripcion"
            ></textarea>
        </div>

        <div class="form-input-container">
            <label for="imagen">Imagen:</label>
            <input
                type="file"
                name="imagen"
                id="imagen"
                accept=".jpg,.jpeg,.png"
            >
        </div>

        <div class="form-input-container">
            <label for="aula_id">Aula:</label>

            <select
                name="aula_id"
                id="aula_id"
                required
            >
                @foreach($aulas as $aula)
                    <option value="{{ $aula->id }}">
                        {{ $aula->nombre_sala }}
                    </option>
                @endforeach
            </select>
        </div>

        <button
            type="submit"
            class="form-btn-submit"
        >
            Guardar Equipo
        </button>

    </form>

    <div class="equipos-list">

        <h2>Listado de Hardware</h2>

        @forelse ($equipos as $equipo)

            <div class="equipo-card">

                <p>
                    <strong>Nombre:</strong>
                    {{ $equipo->nombre }}
                </p>

                <p>
                    <strong>Número de Serie:</strong>
                    {{ $equipo->numero_serie }}
                </p>

                <p>
                    <strong>Descripción:</strong>
                    {{ $equipo->descripcion }}
                </p>

                <p>
                    <strong>Aula:</strong>
                    {{ $equipo->aula?->nombre_sala ?? 'Sin aula asignada' }}
                </p>

                @if($equipo->imagen_ruta)

                    <img
                        src="{{ asset($equipo->imagen_ruta) }}"
                        alt="Imagen del equipo"
                        width="200"
                    >

                @endif

            </div>

        @empty

            <p>No hay equipos registrados en el sistema.</p>

        @endforelse

    </div>

</body>
</html>