@extends('components.layout')

@section('title', 'Política de Privacidad - Sportify')

@section('content')
    <div class="max-w-6xl mx-auto bg-gray-900 p-8 md:p-10 lg:p-12 rounded-lg shadow-2xl text-gray-300">
        <h1 class="text-4xl font-extrabold text-center text-orange-500 mb-8">Política de Privacidad</h1>

        <p class="text-base md:text-lg mb-6 leading-relaxed">
            En <strong>Sportify</strong>, valoramos tu privacidad y nos comprometemos a proteger tus datos personales. Esta
            Política de Privacidad describe cómo recopilamos, utilizamos, almacenamos y compartimos tu información cuando
            accedes o utilizas nuestros servicios.
        </p>

        <div class="space-y-6">
            <section>
                <h2 class="text-2xl font-semibold text-orange-400 mb-2">1. Información que Recopilamos</h2>
                <p class="leading-relaxed text-base md:text-lg">
                    Podemos recopilar la siguiente información personal:
                </p>
                <ul class="list-disc list-inside ml-4 mt-2 space-y-1">
                    <li>Nombre completo</li>
                    <li>Correo electrónico</li>
                    <li>Dirección de envío y facturación</li>
                    <li>Teléfono de contacto</li>
                    <li>Información de pago (de forma segura y cifrada)</li>
                    <li>Historial de compras y navegación</li>
                </ul>
            </section>

            <section>
                <h2 class="text-2xl font-semibold text-orange-400 mb-2">2. Cómo Utilizamos tu Información</h2>
                <p class="leading-relaxed text-base md:text-lg">
                    Utilizamos tus datos personales para:
                </p>
                <ul class="list-disc list-inside ml-4 mt-2 space-y-1">
                    <li>Procesar tus pedidos y gestionar pagos</li>
                    <li>Brindarte atención al cliente</li>
                    <li>Personalizar tu experiencia en el sitio</li>
                    <li>Enviar comunicaciones sobre productos, servicios y promociones</li>
                    <li>Mejorar nuestros servicios y operaciones internas</li>
                </ul>
            </section>

            <section>
                <h2 class="text-2xl font-semibold text-orange-400 mb-2">3. Seguridad de los Datos</h2>
                <p class="leading-relaxed text-base md:text-lg">
                    Aplicamos medidas de seguridad técnicas y organizativas adecuadas para proteger tus datos personales,
                    incluyendo cifrado en transmisiones y almacenamiento, control de acceso y protocolos de autenticación
                    segura.
                </p>
            </section>

            <section>
                <h2 class="text-2xl font-semibold text-orange-400 mb-2">4. Uso de Cookies</h2>
                <p class="leading-relaxed text-base md:text-lg">
                    Utilizamos cookies y tecnologías similares para:
                </p>
                <ul class="list-disc list-inside ml-4 mt-2 space-y-1">
                    <li>Recordar tus preferencias y sesión</li>
                    <li>Mejorar el rendimiento del sitio</li>
                    <li>Realizar análisis de tráfico y comportamiento de usuarios</li>
                </ul>
                <p class="mt-2 leading-relaxed text-base md:text-lg">
                    Puedes configurar tu navegador para bloquear las cookies, aunque algunas funcionalidades pueden verse
                    afectadas.
                </p>
            </section>

            <section>
                <h2 class="text-2xl font-semibold text-orange-400 mb-2">5. Compartición de Información con Terceros</h2>
                <p class="leading-relaxed text-base md:text-lg">
                    No vendemos ni compartimos tu información personal con terceros, salvo en los siguientes casos:
                </p>
                <ul class="list-disc list-inside ml-4 mt-2 space-y-1">
                    <li>Proveedores de servicios necesarios para la operación del sitio (envío, pasarelas de pago, etc.)
                    </li>
                    <li>Cuando lo exige la legislación vigente</li>
                </ul>
            </section>

            <section>
                <h2 class="text-2xl font-semibold text-orange-400 mb-2">6. Derechos del Usuario</h2>
                <p class="leading-relaxed text-base md:text-lg">
                    Tienes derecho a acceder, rectificar, cancelar u oponerte al tratamiento de tus datos personales
                    (derechos ARCO). Para ejercer estos derechos, contáctanos mediante el correo:
                    <a href="mailto:privacidad@sportify.com" class="text-blue-400 underline">privacidad@sportify.com</a>
                </p>
            </section>

            <section>
                <h2 class="text-2xl font-semibold text-orange-400 mb-2">7. Retención de la Información</h2>
                <p class="leading-relaxed text-base md:text-lg">
                    Conservamos tus datos únicamente durante el tiempo necesario para cumplir con los fines establecidos en
                    esta política o según lo exijan las leyes aplicables.
                </p>
            </section>

            <section>
                <h2 class="text-2xl font-semibold text-orange-400 mb-2">8. Cambios en la Política</h2>
                <p class="leading-relaxed text-base md:text-lg">
                    Podemos actualizar esta Política de Privacidad en cualquier momento. Te recomendamos revisarla
                    periódicamente. Las modificaciones serán publicadas en esta misma sección.
                </p>
            </section>

            <section>
                <h2 class="text-2xl font-semibold text-orange-400 mb-2">9. Contacto</h2>
                <p class="leading-relaxed text-base md:text-lg">
                    Si tienes preguntas, dudas o deseas ejercer alguno de tus derechos, contáctanos en:
                </p>
                <p class="mt-2 font-semibold text-base md:text-lg">
                    📧 <a href="mailto:privacidad@sportify.com" class="text-blue-400 underline">privacidad@sportify.com</a>
                </p>
            </section>

            <section class="border-t border-gray-700 pt-6 mt-8">
                <p class="text-gray-400 text-sm text-center">
                    Última actualización: {{ now()->format('d/m/Y') }}
                </p>
            </section>
        </div>
    </div>
@endsection
