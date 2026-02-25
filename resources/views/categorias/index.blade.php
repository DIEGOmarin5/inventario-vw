
<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Categorías
            </h2>
            <a href="{{ route('categorias.create') }}"
               class="px-4 py-2 bg-blue-600 text-white rounded">
                Nueva categoría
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

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">

                    <table class="w-full border">
                        <thead>
                            <tr class="bg-gray-100">
                                <th class="border p-2 text-left">Nombre</th>
                                <th class="border p-2 text-left">Descripción</th>
                                <th class="border p-2 text-left">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($categorias as $categoria)
                                <tr>
                                    <td class="border p-2">{{ $categoria->nombre }}</td>
                                    <td class="border p-2">{{ $categoria->descripcion }}</td>
                                    <td class="border p-2">
                                        <div class="flex gap-2">
                                            <a class="px-3 py-1 bg-gray-200 rounded"
                                               href="{{ route('categorias.edit', $categoria) }}">
                                                Editar
                                            </a>

                                            <form method="POST" action="{{ route('categorias.destroy', $categoria) }}"
                                                  onsubmit="return confirm('¿Eliminar categoría?');">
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
                                    <td class="border p-2" colspan="3">Sin categorías registradas.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>

                    <div class="mt-4">
                        {{ $categorias->links() }}
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
