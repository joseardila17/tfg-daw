@extends('components.layout')

@section('title', 'Gestión de Descuentos - Sportify')

@section('content')
    <div class="w-full max-w-full mx-auto py-6 px-2 sm:px-6 lg:px-8">
        <h1
            class="text-3xl sm:text-4xl font-bold text-center text-orange-500 mb-6 flex items-center justify-center gap-3 mt-3">
            <i class="fas fa-percent"></i> Gestión de Descuentos
        </h1>

        <div class="bg-gray-700 shadow-lg rounded-lg overflow-hidden mb-6">
            <div
                class="flex flex-col sm:flex-row justify-between items-start sm:items-center px-4 sm:px-6 py-4 bg-gray-800 gap-3 sm:gap-0">
                <h2 class="text-2xl sm:text-3xl font-bold text-orange-400">Listas de Descuentos</h2>
                <a href="{{ route('descuentos.create') }}"
                    class="bg-orange-500 text-white px-4 py-2 rounded-full font-semibold hover:bg-orange-600 transition duration-300 ease-in-out text-sm sm:text-base">
                    <i class="fas fa-plus-circle"></i> Nuevo Descuento
                </a>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full text-sm text-white">
                    <thead class="bg-gray-900 text-gray-300 text-xs uppercase">
                        <tr>
                            <th class="p-4 sm:p-6 text-left">ID</th>
                            <th class="p-4 sm:p-6 text-left">Tipo</th>
                            <th class="p-4 sm:p-6 text-left">Valor</th>
                            <th class="p-4 sm:p-6 text-left">Fecha Inicio</th>
                            <th class="p-4 sm:p-6 text-left">Fecha Fin</th>
                            <th class="p-4 sm:p-6 text-left">Producto</th>
                            <th class="p-4 sm:p-6 text-center">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($descuentos as $descuento)
                            <tr class="border-b border-gray-900 hover:bg-gray-600 transition">
                                <td class="p-4 sm:p-6">{{ $descuento->id }}</td>
                                <td class="p-4 sm:p-6 capitalize">{{ $descuento->tipo }}</td>
                                <td class="p-4 sm:p-6">
                                    {{ $descuento->tipo == 'porcentaje' ? $descuento->valor . '%' : $descuento->valor . ' €' }}
                                </td>
                                <td class="p-4 sm:p-6">
                                    {{ \Carbon\Carbon::parse($descuento->fecha_inicio)->format('d/m/Y') }}
                                </td>
                                <td class="p-4 sm:p-6">
                                    {{ \Carbon\Carbon::parse($descuento->fecha_fin)->format('d/m/Y') }}
                                </td>
                                <td class="p-4 sm:p-6">
                                    @forelse ($descuento->productos as $producto)
                                        {{ $producto->nombre }} (ID: {{ $producto->id }})<br>
                                    @empty
                                        <span class="text-gray-400">Sin productos</span>
                                    @endforelse
                                </td>
                                <td class="p-4 sm:p-6 text-center">
                                    <a href="{{ route('descuentos.show', $descuento->id) }}" title="Ver descuento"
                                        class="text-blue-400 hover:text-blue-600 mx-1 transition-colors duration-200">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="{{ route('descuentos.edit', $descuento->id) }}" title="Editar descuento"
                                        class="text-yellow-400 hover:text-yellow-600 mx-1 transition-colors duration-200">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form method="POST" action="{{ route('descuentos.destroy', $descuento->id) }}"
                                        class="delete-form inline-block mt-1">
                                        @csrf
                                        @method('DELETE')
                                        <button type="button"
                                            class="cursor-pointer text-red-500 hover:text-red-700 mx-1 transition-colors duration-200 delete-btn"
                                            data-nombre="el descuento" data-source="la lista de descuentos"
                                            data-titulo="¿Eliminar descuento?" title="Eliminar descuento">
                                            <i class="fas fa-trash-alt"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="p-6 text-center text-gray-400">No hay descuentos registrados.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="px-4 sm:px-6 py-4 bg-gray-800">
                {{ $descuentos->links() }}
            </div>
        </div>
    </div>
@endsection
