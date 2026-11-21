@extends('components.layout')

@section('title', 'Crear Usuarios - Sportify')

@section('content')
    <div class="max-w-5xl mx-auto px-6 py-10 bg-gray-900 rounded-xl shadow-md text-white">
        <h1 class="text-4xl font-bold text-center text-orange-500 mb-8 flex items-center justify-center gap-3">
            <i class="fas fa-user-plus ml-2"></i>
            Crear Usuario
        </h1>

        <form action="{{ route('usuarios.store') }}" method="POST">
            @csrf

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <!-- Nombre -->
                <div>
                    <label for="nombre" class="block text-sm font-medium text-gray-300">Nombre</label>
                    <div class="relative mt-2">
                        <input type="text" name="nombre" id="nombre"
                            class="w-full p-3 pl-10 bg-gray-700 text-white rounded-md focus:outline-none focus:ring-2 {{ $errors->has('nombre') ? 'border border-red-500 ring-red-500' : 'focus:ring-orange-500' }} transition duration-300 ease-in-out"
                            value="{{ old('nombre') }}" placeholder="Ingresa el nombre" required>
                        <i class="fas fa-user absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                    </div>
                    @error('nombre')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Apellidos -->
                <div>
                    <label for="apellidos" class="block text-sm font-medium text-gray-300">Apellidos</label>
                    <div class="relative mt-2">
                        <input type="text" name="apellidos" id="apellidos"
                            class="w-full p-3 pl-10 bg-gray-700 text-white rounded-md focus:outline-none focus:ring-2 {{ $errors->has('apellidos') ? 'border border-red-500 ring-red-500' : 'focus:ring-orange-500' }} transition duration-300 ease-in-out"
                            value="{{ old('apellidos') }}" placeholder="Ingresa los apellidos" required>
                        <i class="fas fa-user-friends absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                    </div>
                    @error('apellidos')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Email -->
                <div>
                    <label for="email" class="block text-sm font-medium text-gray-300">Correo electrónico</label>
                    <div class="relative mt-2">
                        <input type="email" name="email" id="email"
                            class="w-full p-3 pl-10 bg-gray-700 text-white rounded-md focus:outline-none focus:ring-2 {{ $errors->has('email') ? 'border border-red-500 ring-red-500' : 'focus:ring-orange-500' }} transition duration-300 ease-in-out"
                            value="{{ old('email') }}" placeholder="Ingresa el correo electrónico" required>
                        <i class="fas fa-envelope absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                    </div>
                    @error('email')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Dirección -->
                <div>
                    <label for="direccion" class="block text-sm font-medium text-gray-300">Dirección</label>
                    <div class="relative mt-2">
                        <input type="text" name="direccion" id="direccion"
                            class="w-full p-3 pl-10 bg-gray-700 text-white rounded-md focus:outline-none focus:ring-2 {{ $errors->has('direccion') ? 'border border-red-500 ring-red-500' : 'focus:ring-orange-500' }} transition duration-300 ease-in-out"
                            value="{{ old('direccion') }}" placeholder="Ingresa la dirección" required>
                        <i
                            class="fas fa-map-marker-alt absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                    </div>
                    @error('direccion')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Contraseña -->
                <div>
                    <label for="password" class="block text-sm font-medium text-gray-300">Contraseña</label>
                    <div class="relative mt-2">
                        <input type="password" name="password" id="password"
                            class="w-full p-3 pl-10 pr-10 bg-gray-700 text-white rounded-md focus:outline-none focus:ring-2 {{ $errors->has('password') ? 'border border-red-500 ring-red-500' : 'focus:ring-orange-500' }} transition duration-300 ease-in-out"
                            placeholder="Ingresa la contraseña" required>
                        <i class="fas fa-lock absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                        <i id="togglePassword"
                            class="fas fa-eye absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-400 cursor-pointer"></i>
                    </div>
                    @error('password')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Confirmar contraseña -->
                <div>
                    <label for="password_confirmation" class="block text-sm font-medium text-gray-300">Confirmar
                        contraseña</label>
                    <div class="relative mt-2">
                        <input type="password" name="password_confirmation" id="password_confirmation"
                            class="w-full p-3 pl-10 pr-10 bg-gray-700 text-white rounded-md focus:outline-none focus:ring-2 {{ $errors->has('password_confirmation') ? 'border border-red-500 ring-red-500' : 'focus:ring-orange-500' }} transition duration-300 ease-in-out"
                            placeholder="Confirma la contraseña" required>
                        <i class="fas fa-check-circle absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                        <i id="toggleConfirmPassword"
                            class="fas fa-eye absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-400 cursor-pointer"></i>
                    </div>
                    @error('password_confirmation')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Teléfono -->
                <div>
                    <label for="telefono" class="block text-sm font-medium text-gray-300">Teléfono</label>
                    <div class="relative mt-2">
                        <input type="text" name="telefono" id="telefono"
                            class="w-full p-3 pl-10 bg-gray-700 text-white rounded-md focus:outline-none focus:ring-2 {{ $errors->has('telefono') ? 'border border-red-500 ring-red-500' : 'focus:ring-orange-500' }} transition duration-300 ease-in-out"
                            value="{{ old('telefono') }}" placeholder="Ingresa el número de teléfono" required>
                        <i class="fas fa-phone-alt absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                    </div>
                    @error('telefono')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Fecha de nacimiento -->
                <div>
                    <label for="fecha_nacimiento" class="block text-sm font-medium text-gray-300">Fecha de
                        nacimiento</label>
                    <div class="relative mt-2">
                        <!-- Input de tipo text que se convertirá en un calendario -->
                        <input type="text" name="fecha_nacimiento" id="fecha_nacimiento"
                            class="w-full p-3 pl-10 bg-gray-700 text-white rounded-md focus:outline-none focus:ring-2 focus:ring-orange-500 transition duration-300 ease-in-out {{ $errors->has('fecha_nacimiento') ? 'border border-red-500 ring-red-500' : '' }}"
                            value="{{ old('fecha_nacimiento') }}" placeholder="Selecciona la fecha de nacimiento" 
                            readonly required>
                        <!-- Icono de calendario -->
                        <i class="fas fa-calendar-alt absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                    </div>
                    @error('fecha_nacimiento')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Género -->
                <div>
                    <label for="genero" class="block text-sm font-medium text-gray-300">Género</label>
                    <div class="mt-2 flex flex-wrap gap-3">
                        <label class="flex items-center space-x-2 cursor-pointer">
                            <input type="radio" name="genero" value="masculino" class="hidden peer"
                                {{ old('genero') == 'masculino' ? 'checked' : '' }} id="masculino">
                            <span
                                class="inline-block px-4 py-2 rounded-md bg-gray-700 text-white transition duration-300 ease-in-out focus:ring-2 focus:ring-orange-500 focus:outline-none peer-checked:bg-orange-500">
                                Masculino
                            </span>
                        </label>

                        <label class="flex items-center space-x-2 cursor-pointer">
                            <input type="radio" name="genero" value="femenino" class="hidden peer"
                                {{ old('genero') == 'femenino' ? 'checked' : '' }} id="femenino">
                            <span
                                class="inline-block px-4 py-2 rounded-md bg-gray-700 text-white transition duration-300 ease-in-out focus:ring-2 focus:ring-orange-500 focus:outline-none peer-checked:bg-orange-500">
                                Femenino
                            </span>
                        </label>

                        <label class="flex items-center space-x-2 cursor-pointer">
                            <input type="radio" name="genero" value="otro" class="hidden peer"
                                {{ old('genero') == 'otro' ? 'checked' : '' }} id="otro">
                            <span
                                class="inline-block px-4 py-2 rounded-md bg-gray-700 text-white transition duration-300 ease-in-out focus:ring-2 focus:ring-orange-500 focus:outline-none peer-checked:bg-orange-500">
                                Otro
                            </span>
                        </label>
                    </div>
                    @error('genero')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Rol -->
                <div>
                    <label for="rol" class="block text-sm font-medium text-gray-300">Rol</label>
                    <div class="relative mt-2">
                        <select name="rol" id="rol" required
                            class="w-full p-3 pl-10 bg-gray-700 text-white rounded-md focus:outline-none focus:ring-2 {{ $errors->has('rol') ? 'border border-red-500 ring-red-500' : 'focus:ring-orange-500' }} transition duration-300 ease-in-out">
                            <option value="" disabled {{ old('rol') ? '' : 'selected' }}>Selecciona un rol</option>
                            <option value="cliente" {{ old('rol') == 'cliente' ? 'selected' : '' }}>Cliente</option>
                            <option value="administrador" {{ old('rol') == 'administrador' ? 'selected' : '' }}>
                                Administrador</option>
                        </select>
                        <i class="fas fa-user-tag absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                    </div>
                    @error('rol')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Condiciones y términos -->
                <div class="col-span-2 flex items-center">
                    <input type="checkbox" name="acepto_terminos" id="acepto_terminos"
                        class="w-5 h-5 rounded border-gray-300 text-orange-500 focus:ring-orange-500 focus:ring-2 transition duration-300 ease-in-out"
                        required {{ old('acepto_terminos') ? 'checked' : '' }}>
                    <label for="acepto_terminos" class="ml-3 text-sm text-gray-300">
                        Acepto los <a href="{{ url('/terminos-y-condiciones') }}"
                            class="text-orange-500 hover:underline">términos y condiciones</a>.
                    </label>
                    @error('acepto_terminos')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="mt-10 flex justify-between">
                <a href="{{ route('usuarios-crud.indexCrud') }}"
                    class="bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 px-6 rounded-lg transition duration-300">
                    <i class="fas fa-arrow-left mr-2"></i> Volver
                </a>

                <button type="submit"
                    class="bg-orange-500 hover:bg-orange-600 text-white font-medium py-2 px-6 rounded-lg transition duration-300 cursor-pointer">
                    <i class="fas fa-user-plus mr-2"></i> Crear usuario
                </button>
            </div>
        </form>
    </div>
    <script src="https://kit.fontawesome.com/a076d05399.js"></script>
@endsection

@section('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const togglePassword = document.getElementById('togglePassword');
            const passwordField = document.getElementById('password');
            togglePassword.addEventListener('click', () => {
                const type = passwordField.getAttribute('type') === 'password' ? 'text' : 'password';
                passwordField.setAttribute('type', type);
                togglePassword.classList.toggle('fa-eye');
                togglePassword.classList.toggle('fa-eye-slash');
            });

            const toggleConfirmPassword = document.getElementById('toggleConfirmPassword');
            const confirmPasswordField = document.getElementById('password_confirmation');
            toggleConfirmPassword.addEventListener('click', () => {
                const type = confirmPasswordField.getAttribute('type') === 'password' ? 'text' : 'password';
                confirmPasswordField.setAttribute('type', type);
                toggleConfirmPassword.classList.toggle('fa-eye');
                toggleConfirmPassword.classList.toggle('fa-eye-slash');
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
                    "Y-m-d");
            }
        });
    </script>
@endsection
