<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Registrar Activo
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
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

                <form method="POST" action="{{ route('activos.store') }}">
                    @csrf

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block mb-1 font-medium">Número de producto (Folio)</label>
                            <input name="numero_producto" value="{{ old('numero_producto') }}"
                                   class="w-full border rounded p-2" required maxlength="30">
                        </div>

                        <div>
                            <label class="block mb-1 font-medium">Número de serie (Service tag)</label>
                            <input name="numero_serie" value="{{ old('numero_serie') }}"
                                   class="w-full border rounded p-2" required maxlength="80">
                        </div>

                        <div>
                            <label class="block mb-1 font-medium">IP (opcional)</label>
                            <input name="ip_actual" value="{{ old('ip_actual') }}"
                                   class="w-full border rounded p-2" maxlength="45" placeholder="192.168.x.x">
                        </div>

                        <div>
                            <label class="block mb-1 font-medium">Categoría</label>
                            <select name="categoria_id" class="w-full border rounded p-2" required>
                                <option value="">Selecciona</option>
                                @foreach($categorias as $cat)
                                    <option value="{{ $cat->id }}" @selected(old('categoria_id') == $cat->id)>
                                        {{ $cat->nombre }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="md:col-span-2">
                            <label class="block mb-1 font-medium">Características (opcional)</label>
                            <textarea name="caracteristicas" class="w-full border rounded p-2" rows="4"
                                      placeholder="RAM, almacenamiento, procesador, etc...">{{ old('caracteristicas') }}</textarea>
                        </div>
                    </div>

                    <div class="mt-6 flex gap-2">
                        <button class="px-4 py-2 bg-blue-600 text-white rounded" type="submit">
                            Guardar
                        </button>
                        <a class="px-4 py-2 bg-gray-200 rounded" href="{{ route('activos.index') }}">
                            Cancelar
                        </a>
                    </div>

                </form>
            </div>
        </div>
    </div>
</x-app-layout>
