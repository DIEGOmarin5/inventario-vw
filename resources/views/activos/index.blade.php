<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Activos
            </h2>
            <a href="{{ route('activos.create') }}"
               class="px-4 py-2 bg-blue-600 text-white rounded">
                Registrar Activo
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @if(session('success'))
                <div class="mb-4 p-3 bg-green-100 text-green-800 rounded">
                    {{ session('success') }}
                </div>
            @endif

            {{-- Filtros --}}
            <div class="bg-white shadow-sm sm:rounded-lg p-4 mb-4">
                <form method="GET" action="{{ route('activos.index') }}" class="grid grid-cols-1 md:grid-cols-4 gap-3">
                    <div>
                        <label class="block text-sm font-medium mb-1">Buscar</label>
                        <input type="text" name="q" value="{{ $q ?? '' }}"
                               placeholder="Folio, serie, IP o asignado"
                               class="w-full border rounded p-2">
                    </div>

                    <div>
                        <label class="block text-sm font-medium mb-1">Categoría</label>
                        <select name="categoria_id" class="w-full border rounded p-2">
                            <option value="">Todas</option>
                            @foreach($categorias as $cat)
                                <option value="{{ $cat->id }}" @selected(($categoriaId ?? '') == $cat->id)>
                                    {{ $cat->nombre }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium mb-1">Estado</label>
                        <select name="estado" class="w-full border rounded p-2">
                            <option value="">Todos</option>
                            @foreach(['LIBRE','ASIGNADO','REPARACION','BAJA'] as $st)
                                <option value="{{ $st }}" @selected(($estado ?? '') == $st)>{{ $st }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="flex items-end gap-2">
                        <button class="px-4 py-2 bg-gray-800 text-white rounded" type="submit">
                            Filtrar
                        </button>
                        <a class="px-4 py-2 bg-gray-200 rounded" href="{{ route('activos.index') }}">
                            Limpiar
                        </a>
                    </div>
                </form>
            </div>

            {{-- Tabla --}}
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 overflow-x-auto">
                    <table class="w-full border">
                        <thead>
                        <tr class="bg-gray-100">
                            <th class="border p-2 text-left">Folio</th>
                            <th class="border p-2 text-left">Serie</th>
                            <th class="border p-2 text-left">IP</th>
                            <th class="border p-2 text-left">Características</th>
                            <th class="border p-2 text-left">Asignación</th>
                            <th class="border p-2 text-left">Categoría</th>
                            <th class="border p-2 text-left">Estado</th>
                            <th class="border p-2 text-left">Acciones</th>
                        </tr>
                        </thead>
                        <tbody>
                        @forelse($activos as $activo)
                            <tr>
                                <td class="border p-2">{{ $activo->numero_producto }}</td>
                                <td class="border p-2">{{ $activo->numero_serie }}</td>
                                <td class="border p-2">{{ $activo->ip_actual }}</td>
                                <td class="border p-2">
                                    <div class="max-w-xs truncate" title="{{ $activo->caracteristicas }}">
                                        {{ $activo->caracteristicas }}
                                    </div>
                                </td>
                                <td class="border p-2">
                                    @if($activo->asignado_a)
                                        <div class="text-sm">
                                            <div class="font-medium">{{ $activo->asignado_a }}</div>
                                            <div class="text-gray-500">{{ $activo->tipo_asignacion }}</div>
                                        </div>
                                    @else
                                        <span class="text-gray-500">Sin asignar</span>
                                    @endif
                                </td>
                                <td class="border p-2">{{ $activo->categoria?->nombre }}</td>
                                <td class="border p-2">
                                    <span class="px-2 py-1 rounded text-xs
                                        @if($activo->estado==='LIBRE') bg-green-100 text-green-800
                                        @elseif($activo->estado==='ASIGNADO') bg-blue-100 text-blue-800
                                        @elseif($activo->estado==='REPARACION') bg-yellow-100 text-yellow-800
                                        @else bg-gray-200 text-gray-800 @endif
                                    ">
                                        {{ $activo->estado }}
                                    </span>
                                </td>
                                <td class="border p-2">
                                    <div class="flex flex-wrap gap-2">
                                        <a class="px-3 py-1 bg-gray-200 rounded"
                                           href="{{ route('activos.show', $activo) }}">Ver</a>

                                        <a class="px-3 py-1 bg-gray-200 rounded"
                                           href="{{ route('activos.edit', $activo) }}">Editar</a>

                                        <form method="POST" action="{{ route('activos.destroy', $activo) }}"
                                              onsubmit="return confirm('¿Eliminar activo?');">
                                            @csrf
                                            @method('DELETE')
                                            <button class="px-3 py-1 bg-red-600 text-white rounded" type="submit">
                                                Eliminar
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td class="border p-2" colspan="8">Sin activos registrados.</td>
                            </tr>
                        @endforelse
                        </tbody>
                    </table>

                    <div class="mt-4">
                        {{ $activos->links() }}
                    </div>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
