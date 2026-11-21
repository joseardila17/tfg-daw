@extends('components.layout')

@section('title', 'Registro - Sportify')

@section('content')
    <div
        class="max-w-3xl mx-auto p-8 bg-gradient-to-br from-gray-900 via-gray-800 to-gray-900 rounded-2xl shadow-xl border border-gray-700 backdrop-blur-sm relative">

        <div
            class="absolute -top-6 left-1/2 transform -translate-x-1/2 w-14 h-14 bg-orange-500 text-white rounded-full flex items-center justify-center shadow-lg">
            <i class="fas fa-user-plus text-2xl"></i>
        </div>

        <h2 class="text-4xl font-extrabold text-center text-orange-500 mt-12 mb-3 tracking-tight drop-shadow-sm">
            Crear una cuenta
        </h2>
        <p class="text-center text-gray-400 mb-10 text-base leading-relaxed">
            Únete a la comunidad de <span class="font-semibold text-orange-400">Sportify</span>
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

        <form action="{{ route('register.post') }}" method="POST">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <!-- Nombre -->
                <div class="mb-2">
                    <label for="nombre" class="block text-sm font-semibold text-gray-300 mb-2">
                        Nombre
                    </label>
                    <div class="relative">
                        <input type="text" name="nombre" id="nombre"
                            class="w-full px-4 py-3 pl-11 bg-gray-800 text-white rounded-xl border border-gray-700 focus:outline-none focus:ring-2 transition duration-300 ease-in-out
            {{ $errors->has('nombre') ? 'border-red-500 ring-red-500' : 'focus:ring-orange-500' }}"
                            value="{{ old('nombre') }}" placeholder="Ingresa tu nombre" required>
                        <i class="fas fa-user absolute left-4 top-1/2 -translate-y-1/2 text-orange-400 text-base"></i>
                    </div>
                    @error('nombre')
                        <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Apellidos -->
                <div class="mb-2">
                    <label for="apellidos" class="block text-sm font-semibold text-gray-300 mb-2">
                        Apellidos
                    </label>
                    <div class="relative">
                        <input type="text" name="apellidos" id="apellidos"
                            class="w-full px-4 py-3 pl-11 bg-gray-800 text-white rounded-xl border border-gray-700 focus:outline-none focus:ring-2 transition duration-300 ease-in-out
            {{ $errors->has('apellidos') ? 'border-red-500 ring-red-500' : 'focus:ring-orange-500' }}"
                            value="{{ old('apellidos') }}" placeholder="Ingresa tus apellidos" required>
                        <i
                            class="fas fa-user-friends absolute left-4 top-1/2 -translate-y-1/2 text-orange-400 text-base"></i>
                    </div>
                    @error('apellidos')
                        <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Email -->
                <div class="mb-2">
                    <label for="email" class="block text-sm font-semibold text-gray-300 mb-2">
                        Correo electrónico
                    </label>
                    <div class="relative">
                        <input type="email" name="email" id="email" autocomplete="email"
                            class="w-full px-4 py-3 pl-11 bg-gray-800 text-white rounded-xl border border-gray-700 focus:outline-none focus:ring-2 transition duration-300 ease-in-out
            {{ $errors->has('email') ? 'border-red-500 ring-red-500' : 'focus:ring-orange-500' }}"
                            value="{{ old('email') }}" placeholder="Ingresa tu correo electrónico" required>
                        <i class="fas fa-envelope absolute left-4 top-1/2 -translate-y-1/2 text-orange-400 text-base"></i>
                    </div>
                    @error('email')
                        <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Dirección -->
                <div class="mb-2">
                    <label for="direccion" class="block text-sm font-semibold text-gray-300 mb-2">
                        Dirección
                    </label>
                    <div class="relative">
                        <input type="text" name="direccion" id="direccion" autocomplete="street-address"
                            class="w-full px-4 py-3 pl-11 bg-gray-800 text-white rounded-xl border border-gray-700 focus:outline-none focus:ring-2 transition duration-300 ease-in-out
            {{ $errors->has('direccion') ? 'border-red-500 ring-red-500' : 'focus:ring-orange-500' }}"
                            value="{{ old('direccion') }}" placeholder="Ingresa tu dirección" required>
                        <i
                            class="fas fa-map-marker-alt absolute left-4 top-1/2 -translate-y-1/2 text-orange-400 text-base"></i>
                    </div>
                    @error('direccion')
                        <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Contraseña -->
                <div class="mb-2">
                    <label for="password" class="block text-sm font-semibold text-gray-300 mb-2">
                        Contraseña
                    </label>
                    <div class="relative">
                        <input type="password" name="password" id="password" autocomplete="new-password"
                            class="w-full px-4 py-3 pl-11 pr-11 bg-gray-800 text-white rounded-xl border border-gray-700 focus:outline-none focus:ring-2 transition duration-300 ease-in-out
            {{ $errors->has('password') ? 'border-red-500 ring-red-500' : 'focus:ring-orange-500' }}"
                            placeholder="Ingresa tu contraseña" required>
                        <i class="fas fa-lock absolute left-4 top-1/2 -translate-y-1/2 text-orange-400 text-base"></i>
                        <i id="togglePassword"
                            class="fas fa-eye absolute right-4 top-1/2 -translate-y-1/2 text-orange-400 text-base cursor-pointer transition hover:scale-110"></i>
                    </div>
                    @error('password')
                        <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Confirmar contraseña -->
                <div class="mb-2">
                    <label for="password_confirmation" class="block text-sm font-semibold text-gray-300 mb-2">
                        Confirmar contraseña
                    </label>
                    <div class="relative">
                        <input type="password" name="password_confirmation" id="password_confirmation"
                            autocomplete="new-password"
                            class="w-full px-4 py-3 pl-11 pr-11 bg-gray-800 text-white rounded-xl border border-gray-700 focus:outline-none focus:ring-2 transition duration-300 ease-in-out
            {{ $errors->has('password_confirmation') ? 'border-red-500 ring-red-500' : 'focus:ring-orange-500' }}"
                            placeholder="Confirma tu contraseña" required>
                        <i
                            class="fas fa-check-circle absolute left-4 top-1/2 -translate-y-1/2 text-orange-400 text-base"></i>
                        <i id="toggleConfirmPassword"
                            class="fas fa-eye absolute right-4 top-1/2 -translate-y-1/2 text-orange-400 text-base cursor-pointer transition hover:scale-110"></i>
                    </div>
                    @error('password_confirmation')
                        <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Teléfono -->
                <div class="mb-2">
                    <label for="telefono" class="block text-sm font-semibold text-gray-300 mb-2">Teléfono</label>
                    <div class="relative">
                        <input type="text" name="telefono" id="telefono"
                            class="w-full px-4 py-3 pl-11 bg-gray-800 text-white rounded-xl border border-gray-700 focus:outline-none focus:ring-2 transition duration-300 ease-in-out
            {{ $errors->has('telefono') ? 'border-red-500 ring-red-500' : 'focus:ring-orange-500' }}"
                            value="{{ old('telefono') }}" placeholder="Ingresa tu número de teléfono" required>
                        <i class="fas fa-phone-alt absolute left-4 top-1/2 -translate-y-1/2 text-orange-400 text-base"></i>
                    </div>
                    @error('telefono')
                        <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Fecha de nacimiento -->
                <div class="mb-2">
                    <label for="fecha_nacimiento" class="block text-sm font-semibold text-gray-300 mb-2">Fecha de
                        nacimiento</label>
                    <div class="relative">
                        <input type="text" name="fecha_nacimiento" id="fecha_nacimiento"
                            class="w-full px-4 py-3 pl-11 bg-gray-800 text-white rounded-xl border border-gray-700 focus:outline-none focus:ring-2 transition duration-300 ease-in-out
            {{ $errors->has('fecha_nacimiento') ? 'border-red-500 ring-red-500' : 'focus:ring-orange-500' }}"
                            value="{{ old('fecha_nacimiento') }}" placeholder="Selecciona tu fecha de nacimiento"
                            readonly required>
                        <i
                            class="fas fa-calendar-alt absolute left-4 top-1/2 -translate-y-1/2 text-orange-400 text-base"></i>
                    </div>
                    @error('fecha_nacimiento')
                        <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Género -->
                <div class="mb-2">
                    <label for="genero" class="block text-sm font-semibold text-gray-300 mb-2">Género</label>
                    <div class="flex items-center gap-4">
                        <!-- Masculino -->
                        <label class="cursor-pointer">
                            <input type="radio" name="genero" value="masculino" class="hidden peer"
                                {{ old('genero') == 'masculino' ? 'checked' : '' }}>
                            <span
                                class="inline-block px-5 py-2 rounded-xl bg-gray-800 text-white border border-gray-700 transition duration-300 ease-in-out
                peer-checked:bg-orange-500 peer-checked:text-white peer-checked:border-orange-500">
                                Masculino
                            </span>
                        </label>

                        <!-- Femenino -->
                        <label class="cursor-pointer">
                            <input type="radio" name="genero" value="femenino" class="hidden peer"
                                {{ old('genero') == 'femenino' ? 'checked' : '' }}>
                            <span
                                class="inline-block px-5 py-2 rounded-xl bg-gray-800 text-white border border-gray-700 transition duration-300 ease-in-out
                peer-checked:bg-orange-500 peer-checked:text-white peer-checked:border-orange-500">
                                Femenino
                            </span>
                        </label>

                        <!-- Otro -->
                        <label class="cursor-pointer">
                            <input type="radio" name="genero" value="otro" class="hidden peer"
                                {{ old('genero') == 'otro' ? 'checked' : '' }}>
                            <span
                                class="inline-block px-5 py-2 rounded-xl bg-gray-800 text-white border border-gray-700 transition duration-300 ease-in-out
                peer-checked:bg-orange-500 peer-checked:text-white peer-checked:border-orange-500">
                                Otro
                            </span>
                        </label>
                    </div>
                    @error('genero')
                        <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Condiciones y términos -->
                <div class="col-span-2 flex items-center">
                    <label for="acepto_terminos" class="flex items-center space-x-3 select-none cursor-pointer">
                        <span class="text-sm text-gray-300 font-medium">
                            Acepto los
                            <a href="{{ url('/terminos-y-condiciones') }}"
                                class="inline-flex items-center gap-2 text-orange-400 font-semibold transition duration-300 hover:text-orange-500">
                                <span
                                    class="relative after:absolute after:bottom-0 after:left-0 after:w-0 after:h-[2px] after:bg-orange-500 after:transition-all after:duration-300 hover:after:w-full">
                                    términos y condiciones
                                </span>
                                <i class="fas fa-file-contract animate-bounce-slow"></i>
                            </a>
                        </span>
                        <div class="relative">
                            <input type="checkbox" id="acepto_terminos" name="acepto_terminos" class="sr-only peer"
                                {{ old('acepto_terminos') ? 'checked' : '' }}>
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
                </div>
                @error('acepto_terminos')
                    <p class="text-red-500 text-sm mt-1 ml-8">{{ $message }}</p>
                @enderror
            </div>

            {{-- Divider --}}
            <div class="border-t border-gray-700 my-6"></div>

            <!-- Botón para enviar el formulario -->
            <div class="text-center">
                <button type="submit" id="submitBtn"
                    class="inline-flex items-center justify-center bg-gradient-to-r from-orange-500 to-orange-600 text-white px-10 py-3 rounded-full font-semibold uppercase tracking-wider shadow-lg hover:from-orange-600 hover:to-orange-700 transition duration-500 ease-in-out transform hover:scale-105 cursor-pointer">
                    <i class="fas fa-user-plus mr-3 text-lg"></i>
                    Crear cuenta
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
        document.addEventListener('DOMContentLoaded', () => {
            // Toggle para contraseña
            const togglePassword = document.getElementById('togglePassword');
            const passwordField = document.getElementById('password');
            togglePassword.title = "Mostrar contraseña";

            togglePassword.addEventListener('click', () => {
                const currentType = passwordField.getAttribute('type');
                const newType = currentType === 'password' ? 'text' : 'password';
                passwordField.setAttribute('type', newType);
                togglePassword.classList.toggle('fa-eye');
                togglePassword.classList.toggle('fa-eye-slash');
                togglePassword.title = newType === 'password' ? 'Mostrar contraseña' : 'Ocultar contraseña';
            });

            // Toggle para confirmar contraseña
            const toggleConfirmPassword = document.getElementById('toggleConfirmPassword');
            const confirmPasswordField = document.getElementById('password_confirmation');
            toggleConfirmPassword.title = "Mostrar contraseña";

            toggleConfirmPassword.addEventListener('click', () => {
                const currentType = confirmPasswordField.getAttribute('type');
                const newType = currentType === 'password' ? 'text' : 'password';
                confirmPasswordField.setAttribute('type', newType);
                toggleConfirmPassword.classList.toggle('fa-eye');
                toggleConfirmPassword.classList.toggle('fa-eye-slash');
                toggleConfirmPassword.title = newType === 'password' ? 'Mostrar contraseña' :
                    'Ocultar contraseña';
            });
        });

        flatpickr("#fecha_nacimiento", {
            maxDate: "today", // No permite seleccionar fechas futuras
            locale: {
                firstDayOfWeek: 1, // Comienza la semana en lunes
                weekdays: {
                    shorthand: ['Dom', 'Lun', 'Mar', 'Mié', 'Jue', 'Vie', 'Sáb'],
                    longhand: ['Domingo', 'Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes', 'Sábado'],
                },
                months: {
                    shorthand: ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun', 'Jul', 'Ago', 'Sep', 'Oct', 'Nov', 'Dic'],
                    longhand: ['Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio', 'Julio', 'Agosto',
                        'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'
                    ],
                },
            }, // Español
            allowInput: false, // Deshabilitar la entrada manual de fecha
            theme: "dark", // Tema oscuro
            onChange: function(selectedDates, dateStr, instance) {
                // Cuando se seleccione la fecha, la fecha se enviará al backend en formato Y-m-d
                document.getElementById("fecha_nacimiento").value = instance.formatDate(selectedDates[0],
                    "d/m/Y");
            }
        });
    </script>
@endsection
