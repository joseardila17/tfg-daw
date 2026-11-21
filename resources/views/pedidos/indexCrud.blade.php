@extends('components.layout')

@section('title', 'Gestión de Pedidos - Sportify')

@section('content')
    <div class="w-full max-w-full mx-auto py-6 px-2 sm:px-6 lg:px-8">
        <h1
            class="text-3xl sm:text-4xl font-bold text-center text-orange-500 mb-6 flex items-center justify-center gap-3 mt-3">
            <i class="fas fa-clipboard-list"></i>
            Gestión de Pedidos
        </h1>

        <div class="bg-gray-700 shadow-lg rounded-lg overflow-hidden mb-6">
            <div
                class="flex flex-col sm:flex-row justify-between items-start sm:items-center px-4 sm:px-6 py-4 bg-gray-800 gap-3 sm:gap-0">
                <h2 class="text-2xl sm:text-3xl font-bold text-orange-400">Lista de Pedidos</h2>
                <a href="{{ route('pedidos.create') }}"
                    class="bg-orange-500 text-white px-4 py-2 rounded-full font-semibold hover:bg-orange-600 transition duration-300 ease-in-out text-sm sm:text-base">
                    <i class="fas fa-user-plus"></i> Nuevo Pedido
                </a>
            </div>

            <!-- responsive -->
            <div class="overflow-x-auto">
                <table class="min-w-full text-sm text-white">
                    <thead class="bg-gray-900 text-gray-300 text-xs uppercase">
                        <tr>
                            <th class="p-4 sm:p-6 text-left">ID</th>
                            <th class="p-4 sm:p-6 text-left">Cliente</th>
                            <th class="p-4 sm:p-6 text-left">Fecha Pedido</th>
                            <th class="p-4 sm:p-6 text-left">Total Pedido</th>
                            <th class="p-4 sm:p-6 text-left">Dirección Envío</th>
                            <th class="p-4 sm:p-6 text-left">Estado</th>
                            <th class="p-4 sm:p-6 text-center">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($pedidos as $pedido)
                            <tr class="border-b border-gray-900 hover:bg-gray-600 transition">
                                <td class="p-4 sm:p-6">{{ $pedido->id }}</td>
                                <td class="p-4 sm:p-6">
                                    {{ $pedido->usuario_id }} - {{ $pedido->usuario->nombre ?? 'Desconocido' }}
                                    {{ $pedido->usuario->apellidos ?? '' }}
                                </td>
                                <td class="p-4 sm:p-6">
                                    {{ \Carbon\Carbon::parse($pedido->fecha_pedido)->translatedFormat('d/m/Y') }}
                                </td>
                                <td class="p-4 sm:p-6">
                                    {{ $pedido->total }} €
                                </td>
                                <td class="p-4 sm:p-6">
                                    {{ $pedido->direccion_envio ?? 'N/A' }}
                                </td>
                                <td class="p-4 sm:p-6">
                                    <span
                                        class="text-sm px-2 py-1 rounded-full font-semibold
                                        @if ($pedido->estado == 'entregado') pedido-bg-entregado
                                        @elseif ($pedido->estado == 'pendiente')
                                            pedido-bg-pendiente
                                        @elseif ($pedido->estado == 'cancelado')
                                            pedido-bg-cancelado
                                        @elseif ($pedido->estado == 'enviado')
                                            pedido-bg-enviado
                                        @else
                                            pedido-bg-otro @endif">
                                        {{ ucfirst($pedido->estado) }}
                                    </span>
                                </td>
                                <td class="p-4 sm:p-6 text-center">
                                    @if ($pedido->estado == 'cancelado')
                                        <span
                                            class="text-gray-400 italic text-xs sm:text-sm flex items-center justify-center gap-1 w-full">
                                            <i class="fas fa-user-slash mr-1"></i> Pedido cancelado
                                        </span>
                                    @else
                                        <a href="{{ route('pedidos.show', $pedido->id) }}" title="Ver pedido"
                                            class="text-blue-400 hover:text-blue-600 mx-1 transition-colors duration-200">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route('pedidos.edit', $pedido->id) }}" title="Editar pedido"
                                            class="text-yellow-400 hover:text-yellow-600 mx-1 transition-colors duration-200">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form method="POST" action="{{ route('pedidos.destroy', $pedido->id) }}"
                                            class="delete-form inline-block mt-1">
                                            @csrf
                                            @method('DELETE')
                                            <button type="button"
                                                class="cursor-pointer text-red-500 hover:text-red-700 mx-1 transition-colors duration-200 delete-btn"
                                                data-nombre="el pedido" data-source="la lista de pedidos"
                                                data-titulo="¿Eliminar pedido?" title="Eliminar pedido">
                                                <i class="fas fa-trash-alt"></i>
                                            </button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="12" class="p-6 text-center text-gray-400">No hay pedidos registrados.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="px-4 sm:px-6 py-4 bg-gray-800">
                {{ $pedidos->links() }}
            </div>
        </div>
    </div>
@endsection

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<style>
    .pedido-bg-entregado {
        background-color: #16a34a;
    }

    /* green-600 */
    .pedido-bg-pendiente {
        background-color: #ca8a04;
    }

    /* yellow-600 */
    .pedido-bg-cancelado {
        background-color: #dc2626;
    }

    /* red-600 */
    .pedido-bg-enviado {
        background-color: #2563eb;
    }

    /* blue-600 */
    .pedido-bg-otro {
        background-color: #6b7280;
    }

    /* gray-500 */
</style>
