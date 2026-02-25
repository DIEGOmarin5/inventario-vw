<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Generar Responsiva
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">

                @if($errors->any())
                    <div class="mb-4 p-3 bg-red-100 text-red-800 rounded">
                        <ul class="list-disc ml-5">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="mb-4 p-3 bg-gray-50 border rounded">
                    <div class="text-sm text-gray-600">Activo</div>
                    <div class="font-semibold">Folio: {{ $activo->numero_producto }} | Serie: {{ $activo->numero_serie }}</div>
                    <div class="text-sm text-gray-600">
                        Asignado a: <span class="font-medium">{{ $activo->asignado_a }}</span>
                        ({{ $activo->tipo_asignacion }})
                    </div>
                </div>

                <form method="POST" action="{{ route('activos.responsivas.store', $activo) }}">
                    @csrf

                    <div class="mb-4">
                        <label class="block mb-1 font-medium">
                            Recibo (editable)
                        </label>
                        <input name="recibo_descripcion"
                               value="{{ old('recibo_descripcion', $activo->categoria?->nombre . ' - ' . $activo->numero_serie) }}"
                               class="w-full border rounded p-2"
                               maxlength="255"
                               required>
                        <p class="text-xs text-gray-500 mt-1">
                            Este texto aparece en el primer párrafo después de “Recibo …”.
                        </p>
                    </div>

                    <div class="flex gap-2">
                        <button class="px-4 py-2 bg-blue-600 text-white rounded" type="submit">
                            Generar PDF
                        </button>
                        <a class="px-4 py-2 bg-gray-200 rounded" href="{{ route('activos.show', $activo) }}">
                            Cancelar
                        </a>
                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>
