@extends('components.layout')

@section('title', 'Cambiar Contraseña - Sportify')

@section('content')
    <div
        class="max-w-md mx-auto p-8 bg-gradient-to-br from-gray-900 via-gray-800 to-gray-900 rounded-2xl shadow-xl border border-gray-700 backdrop-blur-sm relative">

        <div
            class="absolute -top-6 left-1/2 transform -translate-x-1/2 w-14 h-14 bg-orange-500 text-white rounded-full flex items-center justify-center shadow-lg">
            <i class="fas fa-key text-2xl"></i>
        </div>

        <h2 class="text-4xl font-extrabold text-center text-orange-500 mt-12 mb-3 tracking-tight drop-shadow-sm">
            Cambiar Contraseña
        </h2>
        <p class="text-center text-gray-400 mb-10 text-base leading-relaxed">
            Actualiza tu contraseña para mantener tu cuenta segura
        </p>

        @if (session('success'))
            <div
                class="flex items-center gap-3 bg-green-600/90 text-white px-4 py-3 mb-5 rounded-lg text-sm font-medium shadow-lg border-green-400 animate-fade-in">
                <i class="fas fa-check-circle text-white text-lg"></i>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @if (session('error'))
            <div
                class="flex items-center gap-3 bg-red-600/90 text-white px-4 py-3 mb-5 rounded-lg text-sm font-medium shadow-lg border-red-400 animate-fade-in">
                <i class="fas fa-exclamation-circle text-white text-lg"></i>
                <span>{{ session('error') }}</span>
            </div>
        @endif

        <form action="{{ route('perfil.changePassword') }}" method="POST" class="space-y-6">
            @csrf

            {{-- Contraseña actual --}}
            <div class="mb-6">
                <label for="current_password" class="block text-sm font-semibold text-gray-300 mb-2">Contraseña
                    actual</label>
                <div class="relative">
                    <input type="password" name="current_password" id="current_password" required
                        placeholder="Ingresa tu contraseña actual"
                        class="w-full px-4 py-3 pl-11 pr-11 bg-gray-800 text-white rounded-xl border border-gray-700 focus:outline-none focus:ring-2 transition duration-300 ease-in-out
            {{ $errors->has('current_password') ? 'border-red-500 ring-red-500' : 'focus:ring-orange-500' }}">
                    <i class="fas fa-lock absolute left-4 top-1/2 -translate-y-1/2 text-orange-400 text-base"></i>
                     <i class="fas fa-eye toggle-password absolute right-4 top-1/2 -translate-y-1/2 text-orange-400 text-base cursor-pointer transition hover:scale-110"
                        data-target="current_password" title="Mostrar contraseña"></i>
                </div>
                @error('current_password')
                    <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                @enderror
            </div>

            {{-- Nueva contraseña --}}
            <div class="mb-6">
                <label for="password" class="block text-sm font-semibold text-gray-300 mb-2">Nueva contraseña</label>
                <div class="relative">
                    <input type="password" name="password" id="password" required placeholder="Ingresa tu nueva contraseña"
                        class="w-full px-4 py-3 pl-11 pr-11 bg-gray-800 text-white rounded-xl border border-gray-700 focus:outline-none focus:ring-2 transition duration-300 ease-in-out
            {{ $errors->has('password') ? 'border-red-500 ring-red-500' : 'focus:ring-orange-500' }}">
                    <i class="fas fa-lock-open absolute left-4 top-1/2 -translate-y-1/2 text-orange-400 text-base"></i>
                     <i class="fas fa-eye toggle-password absolute right-4 top-1/2 -translate-y-1/2 text-orange-400 text-base cursor-pointer transition hover:scale-110"
                        data-target="password" title="Mostrar contraseña"></i>
                </div>
                @error('password')
                    <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                @enderror
            </div>

            {{-- Confirmar contraseña --}}
            <div class="mb-6">
                <label for="password_confirmation" class="block text-sm font-semibold text-gray-300 mb-2">Confirmar
                    contraseña</label>
                <div class="relative">
                    <input type="password" name="password_confirmation" id="password_confirmation" required
                        placeholder="Confirma tu nueva contraseña"
                        class="w-full px-4 py-3 pl-11 pr-11 bg-gray-800 text-white rounded-xl border border-gray-700 focus:outline-none focus:ring-2 transition duration-300 ease-in-out
            {{ $errors->has('password_confirmation') ? 'border-red-500 ring-red-500' : 'focus:ring-orange-500' }}">
                    <i class="fas fa-check-circle absolute left-4 top-1/2 -translate-y-1/2 text-orange-400 text-base"></i>
                    <i class="fas fa-eye toggle-password absolute right-4 top-1/2 -translate-y-1/2 text-orange-400 text-base cursor-pointer transition hover:scale-110"
                        data-target="password_confirmation" title="Mostrar contraseña"></i>
                </div>
                @error('password_confirmation')
                    <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                @enderror
            </div>

            {{-- Divider --}}
            <div class="border-t border-gray-700 my-6"></div>

            <!-- Botón para enviar el formulario -->
            <div class="text-center col-span-2">
                <button type="submit" id="submitBtn"
                    class="inline-flex items-center justify-center bg-gradient-to-r from-orange-500 to-orange-600 text-white px-10 py-3 rounded-full font-semibold uppercase tracking-wider shadow-lg hover:from-orange-600 hover:to-orange-700 transition duration-500 ease-in-out transform hover:scale-105 cursor-pointer">
                    <i class="fas fa-save mr-2"></i>
                    Guardar cambios
                </button>
            </div>
        </form>
    </div>
@endsection

@section('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('.toggle-password').forEach(icon => {
                const input = document.getElementById(icon.dataset.target);

                if (input) {
                    icon.addEventListener('click', () => {
                        const isPassword = input.type === 'password';
                        input.type = isPassword ? 'text' : 'password';

                        icon.classList.toggle('fa-eye');
                        icon.classList.toggle('fa-eye-slash');
                        icon.title = isPassword ? 'Ocultar contraseña' : 'Mostrar contraseña';
                    });
                }
            });
        });
    </script>
@endsection
