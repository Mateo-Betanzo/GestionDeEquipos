<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Equipos</title>
    @vite('resources/css/app.css')
</head>
<body class="text-gray-900 font-sans min-h-screen p-4">

    <div class="max-w-7xl mx-auto space-y-12">

        <div class="bg-white p-6 rounded-xl shadow-md border border-gray-200 max-w-2xl mx-auto">
            
            <h1 class="text-2xl font-bold text-gray-800 mb-6 border-b pb-2">
                Registro de Equipos
            </h1>

            <form
                action="{{ route('equipos.store') }}"
                method="POST"
                enctype="multipart/form-data"
                class="space-y-4"
            >
                @csrf

                <div>
                    <label for="nombre" class="block text-sm font-medium text-gray-700 mb-1">
                        Nombre:
                    </label>
                    <input
                        type="text"
                        name="nombre"
                        id="nombre"
                        class="w-full rounded-md border-gray-300 shadow-sm border p-2 focus:border-blue-500 focus:ring focus:ring-blue-200"
                        required
                    >
                </div>

                <div>
                    <label for="numero_serie" class="block text-sm font-medium text-gray-700 mb-1">
                        Número de Serie:
                    </label>
                    <input
                        type="text"
                        name="numero_serie"
                        id="numero_serie"
                        class="w-full rounded-md border-gray-300 shadow-sm border p-2 focus:border-blue-500 focus:ring focus:ring-blue-200"
                        required
                    >
                </div>

                <div>
                    <label for="descripcion" class="block text-sm font-medium text-gray-700 mb-1">
                        Descripción:
                    </label>
                    <textarea
                        name="descripcion"
                        id="descripcion"
                        rows="3"
                        class="w-full rounded-md border-gray-300 shadow-sm border p-2 focus:border-blue-500 focus:ring focus:ring-blue-200"
                    ></textarea>
                </div>

                <div>
                    <label for="imagen" class="block text-sm font-medium text-gray-700 mb-1">
                        Imagen:
                    </label>
                    <input
                        type="file"
                        name="imagen"
                        id="imagen"
                        accept=".jpg,.jpeg,.png"
                        class="w-full rounded-md border-gray-300 shadow-sm border p-2 focus:border-blue-500 focus:ring focus:ring-blue-200 file:mr-4 file:py-1 file:px-3 file:rounded-md file:border-0 file:text-xs file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100"
                    >
                </div>

                <div>
                    <label for="aula_id" class="block text-sm font-medium text-gray-700 mb-1">
                        Aula:
                    </label>
                    <select
                        name="aula_id"
                        id="aula_id"
                        class="w-full rounded-md border-gray-300 shadow-sm border p-2 focus:border-blue-500 focus:ring focus:ring-blue-200"
                        required
                    >
                        @foreach($aulas as $aula)
                            <option value="{{ $aula->id }}">
                                {{ $aula->nombre_sala }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="pt-2">
                    <button
                        type="submit"
                        class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-4 rounded-md transition w-full sm:w-auto"
                    >
                        Guardar Equipo
                    </button>
                </div>

            </form>
        </div>

        <div class="space-y-4 py-12">
            
            <h2 class="text-xl font-bold text-gray-800 py-6">
                Listado de Hardware
            </h2>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 bg-gray-50 rounded-xl">

                @forelse ($equipos as $equipo)

                    <div class="bg-white rounded-xl shadow-md border border-gray-100 transition hover:shadow-lg overflow-hidden flex flex-col justify-between">

                        <div>
                            {{-- Sección Superior Multimedia --}}
                            @if($equipo->imagen_ruta)
                                <img
                                    src="{{ asset($equipo->imagen_ruta) }}"
                                    alt="Imagen del equipo"
                                    class="w-full h-48 object-cover"
                                >
                            @else
                                <div class="w-full h-48 bg-gray-200 flex items-center justify-center text-gray-400">
                                    <span class="text-sm font-medium">Sin imagen</span>
                                </div>
                            @endif

                            {{-- Cuerpo de Información --}}
                            <div class="p-5 space-y-2">
                                <h3 class="text-lg font-bold text-gray-800">
                                    {{ $equipo->nombre }}
                                </h3>

                                <p class="text-sm text-gray-500">
                                    N° de Serie: {{ $equipo->numero_serie }}
                                </p>

                                @if($equipo->descripcion)
                                    <p class="text-sm text-gray-600 line-clamp-3">
                                        {{ $equipo->descripcion }}
                                    </p>
                                @endif
                            </div>
                        </div>

                        {{-- Píldora de Aula --}}
                        <div class="p-5 pt-0">
                            <span class="inline-block bg-blue-50 text-blue-700 px-2.5 py-0.5 rounded-full text-xs font-semibold">
                                {{ $equipo->aula?->nombre_sala ?? 'Sin aula asignada' }}
                            </span>
                        </div>

                    </div>

                @empty

                    <div class="col-span-full py-12 text-center text-gray-500">
                        <p class="text-lg">No hay equipos registrados en el sistema.</p>
                    </div>

                @endforelse

            </div>
        </div>

    </div>

</body>
</html>