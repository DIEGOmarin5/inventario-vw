<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Responsiva #{{ $responsiva->id }}
            </h2>

            <div class="flex gap-2">
                @if($responsiva->pdf_path)
                    <a href="{{ route('responsivas.download', $responsiva) }}"
                       class="px-4 py-2 bg-blue-600 text-white rounded">
                        Descargar PDF
                    </a>
                @endif

                <a href="{{ route('activos.show', $responsiva->activo) }}"
                   class="px-4 py-2 bg-gray-200 rounded">
                    Volver al activo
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
                        <div class="text-sm text-gray-500">Estatus</div>
                        <div class="font-semibold">{{ $responsiva->estatus }}</div>
                    </div>

                    <div>
                        <div class="text-sm text-gray-500">Recibo</div>
                        <div class="font-semibold">{{ $responsiva->recibo_descripcion }}</div>
                    </div>

                    <div>
                        <div class="text-sm text-gray-500">Activo (folio)</div>
                        <div class="font-semibold">{{ $responsiva->activo->numero_producto }}</div>
                    </div>

                    <div>
                        <div class="text-sm text-gray-500">Activo (serie)</div>
                        <div class="font-semibold">{{ $responsiva->activo->numero_serie }}</div>
                    </div>

                    <div class="md:col-span-2">
                        <div class="text-sm text-gray-500">PDF</div>
                        <div class="font-semibold">
                            @if($responsiva->pdf_path)
                                Generado ✅
                            @else
                                No generado
                            @endif
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>

