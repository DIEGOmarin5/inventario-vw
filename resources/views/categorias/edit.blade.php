
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Editar Categoría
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

                <form method="POST" action="{{ route('categorias.update', $categoria) }}">
                    @csrf
                    @method('PUT')

                    <div class="mb-4">
                        <label class="block mb-1 font-medium">Nombre</label>
                        <input name="nombre" value="{{ old('nombre', $categoria->nombre) }}"
                               class="w-full border rounded p-2" required maxlength="80">
                    </div>

                    <div class="mb-4">
                        <label class="block mb-1 font-medium">Descripción (opcional)</label>
                        <input name="descripcion" value="{{ old('descripcion', $categoria->descripcion) }}"
                               class="w-full border rounded p-2" maxlength="255">
                    </div>

                    <div class="flex gap-2">
                        <button class="px-4 py-2 bg-blue-600 text-white rounded" type="submit">
                            Actualizar
                        </button>
                        <a class="px-4 py-2 bg-gray-200 rounded" href="{{ route('categorias.index') }}">
                            Cancelar
                        </a>
                    </div>

                </form>
            </div>
        </div>
    </div>
</x-app-layout>
