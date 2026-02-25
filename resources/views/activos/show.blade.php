<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Detalle de Activo
            </h2>

            <div class="flex gap-2">
                <a href="{{ route('activos.edit', $activo) }}" class="px-4 py-2 bg-gray-200 rounded">
                    Editar
                </a>
                <a href="{{ route('activos.index') }}" class="px-4 py-2 bg-gray-200 rounded">
                    Volver
                </a> 
                <a href="{{ route('activos.responsivas.create', $activo) }}"
                    class="px-4 py-2 bg-blue-600 text-white rounded">
                    Generar Responsiva
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">

            @if(session('success'))
                <div class="mb-4 p-3 bg-green-100 text-green-800 rounded">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                    <div>
                        <div class="text-sm text-gray-500">Folio</div>
                        <div class="font-semibold">{{ $activo->numero_producto }}</div>
                    </div>

                    <div>
                        <div class="text-sm text-gray-500">Serie</div>
                        <div class="font-semibold">{{ $activo->numero_serie }}</div>
                    </div>

                    <div>
                        <div class="text-sm text-gray-500">IP</div>
                        <div class="font-semibold">{{ $activo->ip_actual ?: '—' }}</div>
                    </div>

                    <div>
                        <div class="text-sm text-gray-500">Categoría</div>
                        <div class="font-semibold">{{ $activo->categoria?->nombre }}</div>
                    </div>

                    <div>
                        <div class="text-sm text-gray-500">Estado</div>
                        <div class="font-semibold">{{ $activo->estado }}</div>
                    </div>

                    <div>
                        <div class="text-sm text-gray-500">Asignación</div>
                        <div class="font-semibold">
                            @if($activo->asignado_a)
                                {{ $activo->asignado_a }} ({{ $activo->tipo_asignacion }})
                            @else
                                Sin asignación
                            @endif 
                            @if($activo->asignado_a)
                                <a href="{{ route('activos.responsivas.create', $activo) }}"
                                  class="px-4 py-2 bg-blue-600 text-white rounded">
                                  Generar Responsiva
                                </a>
                            @endif
                        </div>
                    </div>

                    <div class="md:col-span-2">
                        <div class="text-sm text-gray-500">Características</div>
                        <div class="border rounded p-3 mt-1 whitespace-pre-line">{{ $activo->caracteristicas ?: '—' }}</div>
                    </div>

                </div>
            </div>

        </div>
    </div>
</x-app-layout>
