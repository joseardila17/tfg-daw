@extends('components.layout')

@section('title', 'Iniciar Sesión - Sportify')

@section('content')
    <div
        class="max-w-md mx-auto p-8 bg-gradient-to-br from-gray-900 via-gray-800 to-gray-900 rounded-2xl shadow-xl border border-gray-700 backdrop-blur-sm relative">

        <div
            class="absolute -top-6 left-1/2 transform -translate-x-1/2 w-14 h-14 bg-orange-500 text-white rounded-full flex items-center justify-center shadow-lg">
            <i class="fas fa-user text-2xl"></i>
        </div>

        <h2 class="text-4xl font-extrabold text-center text-orange-500 mt-12 mb-3 tracking-tight drop-shadow-sm">
            Bienvenido de nuevo
        </h2>
        <p class="text-center text-gray-400 mb-10 text-base leading-relaxed">
            Inicia sesión para continuar en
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

        <form action="{{ route('login.post') }}" method="POST" class="space-y-6">
            @csrf

            <!-- Email -->
            <div class="mb-6">
                <label for="email" class="block text-sm font-semibold text-gray-300 mb-2">
                    Correo electrónico
                </label>
                <div class="relative">
                    <input type="email" name="email" id="email" autocomplete="email" autofocus
                        placeholder="Ingresa tu correo electrónico" value="{{ old('email') }}" required
                        class="w-full px-4 py-3 pl-11 bg-gray-800 text-white rounded-xl border border-gray-700 focus:outline-none focus:ring-2 transition duration-300 ease-in-out
                {{ $errors->has('email') ? 'border-red-500 ring-red-500' : 'focus:ring-orange-500' }}">
                    <i class="fas fa-envelope absolute left-4 top-1/2 -translate-y-1/2 text-orange-400 text-base"></i>
                </div>
                @error('email')
                    <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                @enderror
            </div>

            <!-- Password -->
            <div class="mb-6">
                <label for="password" class="block text-sm font-semibold text-gray-300 mb-2">
                    Contraseña
                </label>
                <div class="relative">
                    <input type="password" name="password" id="password" autocomplete="current-password"
                        placeholder="Ingresa tu contraseña" required
                        class="w-full px-4 py-3 pl-11 pr-11 bg-gray-800 text-white rounded-xl border border-gray-700 focus:outline-none focus:ring-2 transition duration-300 ease-in-out
                {{ $errors->has('password') ? 'border-red-500 ring-red-500' : 'focus:ring-orange-500' }}">
                    <i class="fas fa-lock absolute left-4 top-1/2 -translate-y-1/2 text-orange-400 text-base"></i>
                    <i id="togglePassword"
                        class="fas fa-eye absolute right-4 top-1/2 -translate-y-1/2 text-orange-400 text-base cursor-pointer transition hover:scale-110"></i>
                </div>
                @error('password')
                    <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                @enderror
            </div>

            <!-- Remember and forgot -->
            <div class="flex items-center justify-between mt-4">
                <label for="remember" class="flex items-center space-x-3 select-none cursor-pointer">
                    <span class="text-sm text-gray-300 font-medium">Recuérdame</span>
                    <div class="relative">
                        <input type="checkbox" id="remember" name="remember" class="sr-only peer"
                            {{ old('remember') ? 'checked' : '' }}>
                        <div
                            class="w-11 h-6 bg-gray-700 rounded-full shadow-inner transition-colors duration-300 ease-in-out
                peer-checked:bg-orange-500">
                        </div>
                        <div
                            class="absolute top-0.5 left-0.5 w-5 h-5 bg-white rounded-full shadow-md transform transition-transform duration-300 ease-in-out
                peer-checked:translate-x-5">
                        </div>
                    </div>
                </label>
                <a href="{{ route('password.request') }}"
                    class="text-sm text-orange-400 font-medium relative flex items-center space-x-1 hover:text-orange-500 transition">
                    <span
                        class="relative after:absolute after:bottom-0 after:left-0 after:w-0 after:h-[2px] after:bg-orange-500 after:transition-all after:duration-300 hover:after:w-full">
                        ¿Olvidaste tu contraseña?
                    </span>
                    <i class="fas fa-key animate-bounce-slow text-orange-400"></i>
                </a>
            </div>

            {{-- Divider --}}
            <div class="border-t border-gray-700 my-6"></div>

            {{-- Botón --}}
            <div class="text-center">
                <button type="submit" id="submitBtn"
                    class="inline-flex items-center justify-center bg-gradient-to-r from-orange-500 to-orange-600 text-white px-10 py-3 rounded-full font-semibold uppercase tracking-wider shadow-lg hover:from-orange-600 hover:to-orange-700 transition duration-500 ease-in-out transform hover:scale-105 cursor-pointer">
                    <i class="fas fa-sign-in-alt mr-3 text-lg"></i>
                    Iniciar sesión
                </button>
            </div>

            <!-- Register link -->
            <p class="text-center text-sm text-gray-400 mt-8">
                ¿No tienes una cuenta?
                <a href="{{ route('register') }}"
                    class="inline-flex items-center gap-2 text-orange-400 font-semibold transition duration-300 hover:text-orange-500">
                    <span
                        class="relative after:absolute after:bottom-0 after:left-0 after:w-0 after:h-[2px] after:bg-orange-500 after:transition-all after:duration-300 hover:after:w-full">
                        Regístrate aquí
                    </span>
                    <i class="fas fa-user-plus animate-bounce-slow"></i>
                </a>
            </p>
        </form>
    </div>
@endsection

@section('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const togglePassword = document.getElementById('togglePassword');
            const passwordField = document.getElementById('password');

            // Set initial title
            togglePassword.title = 'Mostrar contraseña';

            togglePassword.addEventListener('click', () => {
                const isPassword = passwordField.getAttribute('type') === 'password';
                passwordField.setAttribute('type', isPassword ? 'text' : 'password');
                togglePassword.classList.toggle('fa-eye');
                togglePassword.classList.toggle('fa-eye-slash');
                togglePassword.title = isPassword ? 'Ocultar contraseña' : 'Mostrar contraseña';
            });
        });
    </script>
@endsection
