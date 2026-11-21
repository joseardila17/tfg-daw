@extends('components.layout')

@section('title', 'Nueva contraseña - Sportify')

@section('content')
    <div
        class="max-w-lg mx-auto p-8 bg-gradient-to-br from-gray-900 via-gray-800 to-gray-900 rounded-2xl shadow-xl border border-gray-700 backdrop-blur-sm relative">

        <!-- Ícono principal -->
        <div
            class="absolute -top-6 left-1/2 transform -translate-x-1/2 w-14 h-14 bg-orange-500 text-white rounded-full flex items-center justify-center shadow-lg">
            <i class="fas fa-key text-2xl"></i>
        </div>

        <h2 class="text-4xl font-extrabold text-center text-orange-500 mt-14 mb-3 tracking-tight drop-shadow-sm">
            Restablecer contraseña
        </h2>
        <p class="text-center text-gray-400 mb-10 text-base leading-relaxed">
            Ingresa tu nueva contraseña para continuar en
            <span class="font-semibold text-orange-400">Sportify</span>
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

        <form action="{{ route('password.update') }}" method="POST" class="space-y-6">
            @csrf
            <input type="hidden" name="token" value="{{ $token }}">
            <input type="hidden" name="email" value="{{ $email }}">

            {{-- Nueva contraseña --}}
            <div class="mb-6">
                <label for="password" class="block text-sm font-semibold text-gray-300 mb-2">Nueva contraseña</label>
                <div class="relative">
                    <input type="password" name="password" id="password"
                        class="w-full px-4 py-3 pl-11 pr-11 bg-gray-800 text-white rounded-xl border border-gray-700 focus:outline-none focus:ring-2 transition duration-300 ease-in-out
            {{ $errors->has('password') ? 'border-red-500 ring-red-500' : 'focus:ring-orange-500' }}"
                        placeholder="Ingresa tu nueva contraseña" required>
                    <i class="fas fa-lock absolute left-4 top-1/2 -translate-y-1/2 text-orange-400 text-base"></i>
                    <i class="fas fa-eye absolute right-4 top-1/2 -translate-y-1/2 text-orange-400 text-base cursor-pointer transition hover:scale-110"
                        onclick="togglePassword('password', this)"></i>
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
                    <input type="password" name="password_confirmation" id="password_confirmation"
                        class="w-full px-4 py-3 pl-11 pr-11 bg-gray-800 text-white rounded-xl border border-gray-700 focus:outline-none focus:ring-2 transition duration-300 ease-in-out
            {{ $errors->has('password_confirmation') ? 'border-red-500 ring-red-500' : 'focus:ring-orange-500' }}"
                        placeholder="Confirma tu nueva contraseña" required>
                    <i class="fas fa-check-circle absolute left-4 top-1/2 -translate-y-1/2 text-orange-400 text-base"></i>
                    <i class="fas fa-eye absolute right-4 top-1/2 -translate-y-1/2 text-orange-400 text-base cursor-pointer transition hover:scale-110"
                        onclick="togglePassword('password_confirmation', this)"></i>
                </div>
                @error('password_confirmation')
                    <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                @enderror
            </div>

            {{-- Divider --}}
            <div class="border-t border-gray-700 my-6"></div>

            {{-- Botón --}}
            <div class="text-center">
                <button type="submit" id="submitBtn"
                    class="inline-flex items-center justify-center bg-gradient-to-r from-orange-500 to-orange-600 text-white px-10 py-3 rounded-full font-semibold uppercase tracking-wider shadow-lg hover:from-orange-600 hover:to-orange-700 transition duration-500 ease-in-out transform hover:scale-105 cursor-pointer">
                    <i class="fas fa-save mr-1"></i> Guardar contraseña
                </button>
            </div>

            <!-- Enlace login -->
            <p class="mt-6 text-sm text-center text-gray-300">
                ¿Ya tienes una cuenta?
                <a href="{{ route('login') }}"
                    class="inline-flex items-center gap-2 text-orange-400 font-semibold transition duration-300 hover:text-orange-500 ml-1">
                    <span
                        class="relative after:absolute after:bottom-0 after:left-0 after:w-0 after:h-[2px] after:bg-orange-500 after:transition-all after:duration-300 hover:after:w-full">
                        Inicia sesión aquí
                    </span>
                    <i class="fas fa-sign-in-alt animate-bounce-slow"></i>
                </a>
            </p>
        </form>
    </div>
@endsection

@section('scripts')
    <script>
        function togglePassword(fieldId, iconElement) {
            const input = document.getElementById(fieldId);
            const icon = iconElement;

            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        }
    </script>
@endsection
