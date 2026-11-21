@extends('components.layout')

@section('title', 'Ver Usuarios - Sportify')

@section('content')
    <div class="max-w-5xl mx-auto px-6 py-10 bg-gray-900 rounded-xl shadow-md text-white">
        <h1 class="text-3xl font-bold text-orange-500 mb-8 flex items-center gap-3">
            <i class="fas fa-user-circle"></i> Detalles del Usuario
        </h1>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="block text-sm font-medium text-gray-400">Nombre</label>
                <p class="mt-1 p-3 bg-gray-800 rounded-md">{{ $usuario->nombre }}</p>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-400">Apellidos</label>
                <p class="mt-1 p-3 bg-gray-800 rounded-md">{{ $usuario->apellidos }}</p>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-400">Email</label>
                <p class="mt-1 p-3 bg-gray-800 rounded-md">{{ $usuario->email }}</p>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-400">Teléfono</label>
                <p class="mt-1 p-3 bg-gray-800 rounded-md">{{ $usuario->telefono }}</p>
            </div>

            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-gray-400">Dirección</label>
                <p class="mt-1 p-3 bg-gray-800 rounded-md">{{ $usuario->direccion }}</p>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-400">Fecha de Nacimiento</label>
                <p class="mt-1 p-3 bg-gray-800 rounded-md">
                    {{ \Carbon\Carbon::parse($usuario->fecha_nacimiento)->locale('es')->isoFormat('D [de] MMMM [de] YYYY') }}
                </p>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-400">Género</label>
                <p class="mt-1 p-3 bg-gray-800 rounded-md capitalize">
                    <i
                        class="fas {{ $usuario->genero === 'masculino' ? 'fa-mars text-blue-400' : ($usuario->genero === 'femenino' ? 'fa-venus text-pink-400' : 'fa-genderless text-gray-400') }}"></i>
                    {{ $usuario->genero }}
                </p>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-400">Rol</label>
                <p class="mt-1 p-3 bg-gray-800 rounded-md capitalize">
                    <i
                        class="fas {{ $usuario->rol === 'cliente' ? 'fa-user text-green-400' : 'fa-user-tie text-yellow-400' }}"></i>
                    {{ $usuario->rol }}
                </p>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-400">Email Verificado</label>
                <p class="mt-1 p-3 bg-gray-800 rounded-md">
                    @if ($usuario->email_verificado)
                        <span class="text-green-400"><i class="fas fa-check-circle mr-1"></i> Sí</span>
                    @else
                        <span class="text-red-400"><i class="fas fa-times-circle mr-1"></i> No</span>
                    @endif
                </p>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-400">Fecha de Registro</label>
                <p class="mt-1 p-3 bg-gray-800 rounded-md">
                    {{ \Carbon\Carbon::parse($usuario->fecha_registro)->locale('es')->isoFormat('D [de] MMMM [de] YYYY, H:mm') }}
                </p>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-400">Primera Compra</label>
                <p class="mt-1 p-3 bg-gray-800 rounded-md">
                    @if ($usuario->primera_compra)
                        <span class="text-green-400"><i class="fas fa-check-circle mr-1"></i> Sí</span>
                    @else
                        <span class="text-red-400"><i class="fas fa-times-circle mr-1"></i> No</span>
                    @endif
                </p>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-400">Activo</label>
                <p class="mt-1 p-3 bg-gray-800 rounded-md">
                    @if ($usuario->activo)
                        <span class="text-green-400"><i class="fas fa-check-circle mr-1"></i> Sí</span>
                    @else
                        <span class="text-red-400"><i class="fas fa-times-circle mr-1"></i> No</span>
                    @endif
                </p>
            </div>
        </div>

        <div class="mt-10 flex justify-between flex-wrap gap-4">
            <a href="{{ route('usuarios-crud.indexCrud') }}"
                class="bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 px-6 rounded-lg transition duration-300">
                <i class="fas fa-arrow-left mr-2"></i> Volver
            </a>

            <div class="flex gap-4">
                <a href="{{ route('usuarios.edit', $usuario) }}"
                    class="bg-orange-500 hover:bg-orange-600 text-white font-medium py-2 px-6 rounded-lg transition duration-300">
                    <i class="fas fa-edit mr-2"></i> Editar
                </a>

                <form method="POST" action="{{ route('usuarios.destroy', $usuario) }}">
                    @csrf
                    @method('DELETE')
                    <button type="button"
                        class="delete-btn bg-red-600 hover:bg-red-700 text-white font-medium py-2 px-6 rounded-lg transition duration-300 cursor-pointer"
                        data-nombre="{{ $usuario->nombre }} {{ $usuario->apellidos }}" data-source="su ficha de usuario"
                        data-titulo="¿Eliminar usuario?" title="Eliminar usuario">
                        <i class="fas fa-trash-alt mr-2"></i> Eliminar
                    </button>
                </form>
            </div>
        </div>
    </div>
@endsection

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

