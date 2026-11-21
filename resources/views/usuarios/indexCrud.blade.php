@extends('components.layout')

@section('title', 'Usuarios - Sportify')

@section('content')
    <div class="w-full max-w-full mx-auto py-6 px-2 sm:px-6 lg:px-8">
        <h1
            class="text-3xl sm:text-4xl font-bold text-center text-orange-500 mb-6 flex items-center justify-center gap-3 mt-12">
            <i class="fas fa-users text-orange-500 text-2xl sm:text-3xl"></i>
            Gestión de Usuarios
        </h1>

        <div class="bg-gray-700 shadow-lg rounded-lg overflow-hidden mb-6">
            <div
                class="flex flex-col sm:flex-row justify-between items-start sm:items-center px-4 sm:px-6 py-4 bg-gray-800 gap-3 sm:gap-0">
                <h2 class="text-2xl sm:text-3xl font-bold text-orange-400">Lista de Usuarios</h2>
                <a href="{{ route('usuarios.create') }}"
                    class="bg-orange-500 text-white px-4 py-2 rounded-full font-semibold hover:bg-orange-600 transition duration-300 ease-in-out text-sm sm:text-base">
                    <i class="fas fa-user-plus"></i> Nuevo Usuario
                </a>
            </div>

            <!-- responsive -->
            <div class="overflow-x-auto">
                <table class="min-w-full text-sm text-white">
                    <thead class="bg-gray-900 text-gray-300 text-xs uppercase">
                        <tr>
                            <th class="p-4 sm:p-6 text-left">ID</th>
                            <th class="p-4 sm:p-6 text-left">Nombre</th>
                            <th class="p-4 sm:p-6 text-left hidden lg:table-cell">Correo</th>
                            <th class="p-4 sm:p-6 text-left hidden xl:table-cell">Teléfono</th>
                            <th class="p-4 sm:p-6 text-left hidden xl:table-cell">Dirección</th>
                            <th class="p-4 sm:p-6 text-left hidden xl:table-cell">Nacimiento</th>
                            <th class="p-4 sm:p-6 text-left hidden xl:table-cell">Género</th>
                            <th class="p-4 sm:p-6 text-left hidden lg:table-cell">Registro</th>
                            <th class="p-4 sm:p-6 text-left hidden lg:table-cell">Rol</th>
                            <th class="p-4 sm:p-6 text-left hidden lg:table-cell">¿1ª Compra?</th>
                            <th class="p-4 sm:p-6 text-left">Activo</th>
                            <th class="p-4 sm:p-6 text-center">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($usuarios as $usuario)
                            <tr class="border-b border-gray-900 hover:bg-gray-600 transition">
                                <td class="p-4 sm:p-6">{{ $usuario->id }}</td>
                                <td class="p-4 sm:p-6">{{ $usuario->nombre . ' ' . $usuario->apellidos }}</td>
                                <td class="p-4 sm:p-6 hidden lg:table-cell">{{ $usuario->email }}</td>
                                <td class="p-4 sm:p-6 hidden xl:table-cell">{{ $usuario->telefono ?? 'N/A' }}</td>
                                <td class="p-4 sm:p-6 hidden xl:table-cell">{{ $usuario->direccion ?? 'N/A' }}</td>
                                <td class="p-4 sm:p-6 hidden xl:table-cell">
                                    {{ \Carbon\Carbon::parse($usuario->fecha_nacimiento)->translatedFormat('d/m/Y') }}</td>
                                <td class="p-4 sm:p-6 hidden xl:table-cell capitalize">{{ $usuario->genero }}</td>
                                <td class="p-4 sm:p-6 hidden lg:table-cell">
                                    {{ \Carbon\Carbon::parse($usuario->fecha_registro)->translatedFormat('d/m/Y') }}</td>
                                <td class="p-4 sm:p-6 hidden lg:table-cell capitalize">{{ $usuario->rol }}</td>
                                <td class="p-4 sm:p-6 hidden lg:table-cell"><span
                                        class="text-sm px-2 py-1 rounded-full font-semibold {{ $usuario->primera_compra ? 'bg-green-600' : 'bg-red-600' }}">
                                        {{ $usuario->primera_compra ? 'Sí' : 'No' }}
                                    </span>
                                </td>
                                <td class="p-4 sm:p-6">
                                    <span
                                        class="text-sm px-2 py-1 rounded-full font-semibold {{ $usuario->activo ? 'bg-green-600' : 'bg-red-600' }}">
                                        {{ $usuario->activo ? 'Sí' : 'No' }}
                                    </span>
                                </td>
                                <td class="p-4 sm:p-6 text-center">
                                    @if (!$usuario->activo)
                                        <span class="text-gray-400 italic text-xs sm:text-sm flex items-center gap-1">
                                            <i class="fas fa-user-slash mr-1"></i> Usuario eliminado
                                        </span>
                                    @else
                                        <a href="{{ route('usuarios.show', $usuario->id) }}" title="Ver usuario"
                                            class="text-blue-400 hover:text-blue-600 mx-1 transition-colors duration-200">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route('usuarios.edit', $usuario->id) }}" title="Editar usuario"
                                            class="text-yellow-400 hover:text-yellow-600 mx-1 transition-colors duration-200">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form method="POST" action="{{ route('usuarios.destroy', $usuario->id) }}"
                                            class="delete-form inline-block mt-1">
                                            @csrf
                                            @method('DELETE')
                                            <button type="button"
                                                class="cursor-pointer text-red-500 hover:text-red-700 mx-1 transition-colors duration-200 delete-btn"
                                                data-nombre="{{ $usuario->nombre }} {{ $usuario->apellidos }}"
                                                data-source="la lista de usuarios"
                                                data-titulo="¿Eliminar usuario?"
                                                title="Eliminar usuario">
                                                <i class="fas fa-trash-alt"></i>
                                            </button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="12" class="p-6 text-center text-gray-400">No hay usuarios registrados.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="px-4 sm:px-6 py-4 bg-gray-800">
                {{ $usuarios->links() }}
            </div>
        </div>
    </div>
@endsection

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

