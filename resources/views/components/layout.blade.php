<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Sportify - Tienda de deportes')</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper/swiper-bundle.min.css">
    <script src="https://cdn.jsdelivr.net/npm/swiper/swiper-bundle.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="stylesheet" href="https://unpkg.com/swiper/swiper-bundle.min.css" />
    <script src="https://unpkg.com/swiper/swiper-bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@2.8.2/dist/alpine.min.js" defer></script>
    <script src="https://kit.fontawesome.com/a076d05399.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/choices.js/public/assets/styles/choices.min.css" />
    <script src="https://cdn.jsdelivr.net/npm/choices.js/public/assets/scripts/choices.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/particles.js@2.0.0/particles.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap-input-spinner@1.14.0/src/bootstrap-input-spinner.min.js"></script>
    <script src="//unpkg.com/alpinejs" defer></script>
    {{-- <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/css/bootstrap.min.css"> --}}
    <meta name="csrf-token" content="{{ csrf_token() }}">
</head>

<body class="bg-gray-800 text-white">

    <!-- Incluir el Header -->
    <x-header />

    <!-- Contenido principal -->
    <main class="{{ isset($isIndex) && $isIndex ? '' : 'max-w-[90rem] mx-auto py-8 px-4' }}">
        @if (
            !Request::routeIs(
                'login',
                'register',
                'verificar.codigo',
                'password.*',
                'perfil.changePasswordForm',
                'perfil.edit',
                'contacto.formulario'))
            <x-errores />
        @endif

        @yield('content')
    </main>

    <!-- Incluir el Footer -->
    <x-footer />

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('form').forEach(form => {
                form.addEventListener('submit', function(e) {
                    // Si ya está desactivado, no vuelve a enviarlo
                    if (form.dataset.submitted === "true") {
                        e.preventDefault();
                        return;
                    }

                    // Marca como enviado
                    form.dataset.submitted = "true";

                    // Desactiva todos los botones de envío del formulario
                    form.querySelectorAll('button[type="submit"]').forEach(btn => {
                        btn.disabled = true;
                        btn.classList.add('opacity-50', 'cursor-not-allowed');
                        btn.innerHTML +=
                            ' <i class="fas fa-spinner fa-spin ml-1"></i>'; // opcional: ícono de carga
                    });
                });
            });
        });

        document.addEventListener('DOMContentLoaded', function() {
            const deleteButtons = document.querySelectorAll('.delete-btn');

            deleteButtons.forEach(button => {
                button.addEventListener('click', function(e) {
                    e.preventDefault();

                    const form = this.closest('form');
                    const nombre = this.dataset.nombre;
                    const source = this.dataset.source;
                    const titulo = this.dataset.titulo;

                    Swal.fire({
                        title: titulo,
                        text: `¿Seguro que deseas eliminar ${nombre} de ${source}?`,
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonText: 'Sí, eliminar',
                        cancelButtonText: 'Cancelar',
                        customClass: {
                            actions: 'flex justify-end space-x-3 mt-3',
                            confirmButton: 'bg-orange-500 hover:bg-orange-600 text-white px-4 py-2 rounded-md text-base cursor-pointer',
                            cancelButton: 'bg-gray-200 hover:bg-gray-300 text-gray-800 px-4 py-2 rounded-md text-base cursor-pointer',
                        },
                        buttonsStyling: false
                    }).then((result) => {
                        if (result.isConfirmed) {
                            form.submit();
                        }
                    });
                });
            });
        });
    </script>

    <style>
        /* Estilo general del select */
        .choices__inner {
            background-color: #374151 !important;
            /* bg-gray-700 */
            color: #ffffff !important;
            border-radius: 0.5rem;
            border: 1px solid #4b5563 !important;
            /* border-gray-600 */
            padding: 0.5rem 0.75rem;
        }

        /* Estilo del input dentro del select */
        .choices__input {
            background-color: transparent !important;
            color: #ffffff !important;
            caret-color: #f97316;
            /* naranja */
        }

        /* Dropdown (lista de opciones) */
        .choices__list--dropdown,
        .choices__list[aria-expanded] {
            background-color: #1f2937 !important;
            /* bg-gray-800 */
            color: #ffffff;
            border: 1px solid #4b5563 !important;
        }

        /* Elemento resaltado (al pasar el ratón) */
        .choices__item--selectable.is-highlighted {
            background-color: #4b5563 !important;
            /* gris intermedio */
            color: white;
        }

        /* Flecha del desplegable */
        .choices[data-type*="select-one"]::after {
            border-color: white transparent transparent;
        }

        /* Etiquetas del select múltiple (si llegas a usarlo) */
        .choices__item--choice {
            background-color: #1f2937;
            color: white;
        }

        @keyframes bounce-slow {

            0%,
            100% {
                transform: translateY(0);
            }

            50% {
                transform: translateY(-4px);
            }
        }

        .animate-bounce-slow {
            animation: bounce-slow 2s infinite;
        }

        #particles-js {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: 0;
        }

        @keyframes fade-in-up {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .animate-fade-in-up {
            animation: fade-in-up 0.8s ease-out;
        }

        .flip-card {
            perspective: 1500px;
        }

        .flip-card-inner {
            position: relative;
            width: 100%;
            height: 100%;
            transition: transform 0.8s;
            transform-style: preserve-3d;
        }

        .flip-card:hover .flip-card-inner {
            transform: rotateY(180deg);
        }

        .flip-card-front,
        .flip-card-back {
            position: absolute;
            width: 100%;
            height: 100%;
            backface-visibility: hidden;
            border-radius: 1rem;
        }

        .flip-card-back {
            transform: rotateY(180deg);
        }
    </style>

</body>

</html>

@yield('scripts')
