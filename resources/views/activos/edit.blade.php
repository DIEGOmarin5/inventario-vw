<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Editar Activo
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">

                @if(session('success'))
                    <div class="mb-4 p-3 bg-green-100 text-green-800 rounded">
                        {{ session('success') }}
                    </div>
                @endif

                @if($errors->any())
                    <div class="mb-4 p-3 bg-red-100 text-red-800 rounded">
                        <ul class="list-disc ml-5">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('activos.update', $activo) }}">
                    @csrf
                    @method('PUT')

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                        <div>
                            <label class="block mb-1 font-medium">Folio (no editable)</label>
                            <input value="{{ $activo->numero_producto }}" class="w-full border rounded p-2 bg-gray-100" disabled>
                        </div>

                        <div>
                            <label class="block mb-1 font-medium">Serie (no editable)</label>
                            <input value="{{ $activo->numero_serie }}" class="w-full border rounded p-2 bg-gray-100" disabled>
                        </div>

                        <div>
                            <label class="block mb-1 font-medium">IP</label>
                            <input name="ip_actual" value="{{ old('ip_actual', $activo->ip_actual) }}"
                                   class="w-full border rounded p-2" maxlength="45">
                        </div>

                        <div>
                            <label class="block mb-1 font-medium">Categoría</label>
                            <select name="categoria_id" class="w-full border rounded p-2" required>
                                @foreach($categorias as $cat)
                                    <option value="{{ $cat->id }}" @selected(old('categoria_id', $activo->categoria_id) == $cat->id)>
                                        {{ $cat->nombre }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block mb-1 font-medium">Tipo de asignación</label>
                            <select name="tipo_asignacion" class="w-full border rounded p-2">
                                <option value="">Sin asignación</option>
                                <option value="PERSONA" @selected(old('tipo_asignacion', $activo->tipo_asignacion) === 'PERSONA')>PERSONA</option>
                                <option value="DEPARTAMENTO" @selected(old('tipo_asignacion', $activo->tipo_asignacion) === 'DEPARTAMENTO')>DEPARTAMENTO</option>
                            </select>
                        </div>

                        <div>
                            <label class="block mb-1 font-medium">Asignado a</label>
                            <input name="asignado_a" value="{{ old('asignado_a', $activo->asignado_a) }}"
                                   class="w-full border rounded p-2" maxlength="150" placeholder="Nombre o departamento">
                            <p class="text-xs text-gray-500 mt-1">Si está vacío, el activo se marcará como LIBRE.</p>
                        </div>

                        <div>
                            <label class="block mb-1 font-medium">Estado</label>
                            <select name="estado" class="w-full border rounded p-2">
                                @foreach(['LIBRE','ASIGNADO','REPARACION','BAJA'] as $st)
                                    <option value="{{ $st }}" @selected(old('estado', $activo->estado) === $st)>{{ $st }}</option>
                                @endforeach
                            </select>
                            <p class="text-xs text-gray-500 mt-1">Si asignas a alguien, el sistema lo pondrá en ASIGNADO automáticamente.</p>
                        </div>

                        <div class="md:col-span-2">
                            <label class="block mb-1 font-medium">Características</label>
                            <textarea name="caracteristicas" class="w-full border rounded p-2" rows="4">{{ old('caracteristicas', $activo->caracteristicas) }}</textarea>
                        </div>

                    </div>

                    <div class="mt-6 flex gap-2">
                        <button class="px-4 py-2 bg-blue-600 text-white rounded" type="submit">
                            Guardar cambios
                        </button>
                        <a class="px-4 py-2 bg-gray-200 rounded" href="{{ route('activos.index') }}">
                            Volver
                        </a>
                    </div>

                </form>
            </div>
        </div>
    </div>
</x-app-layout>
