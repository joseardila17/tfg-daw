<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Factura #{{ $pedido->id }}</title>
    <style>
        body {
            font-family: 'Helvetica Neue', 'Arial', sans-serif;
            font-size: 14px;
            color: #2c3e50;
            background-color: #ffffff;
            margin: 0;
            padding: 0;
        }

        .container {
            width: 90%;
            margin: 40px auto;
            padding: 30px;
            background-color: #fdfdfd;
            border: 1px solid #ccc;
            border-radius: 10px;
        }

        .header,
        .footer {
            text-align: center;
            margin-bottom: 30px;
        }

        .header h1 {
            font-size: 28px;
            margin-bottom: 5px;
            color: #e67e22;
        }

        .logo img {
            width: 120px;
            margin-bottom: 10px;
        }

        .info {
            display: flex;
            justify-content: space-between;
            margin-bottom: 25px;
        }

        .info .section {
            width: 48%;
        }

        .info .section h3 {
            color: #34495e;
            margin-bottom: 8px;
            font-size: 16px;
            border-bottom: 1px solid #ccc;
            padding-bottom: 5px;
        }

        .info .section p {
            margin: 3px 0;
            color: #555;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        th,
        td {
            border: 1px solid #ddd;
            padding: 10px;
        }

        th {
            background-color: #f3f3f3;
            color: #333;
            font-weight: bold;
            text-transform: uppercase;
            font-size: 13px;
        }

        td {
            background-color: #fff;
            font-size: 13px;
        }

        .right {
            text-align: right;
        }

        .total-row td {
            font-weight: bold;
            background-color: #f9f9f9;
        }

        .highlight {
            color: #27ae60;
        }

        .footer {
            font-size: 13px;
            color: #7f8c8d;
            margin-top: 40px;
        }

        .footer .address {
            margin-top: 5px;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="header">
            <div class="logo">
                <img src="{{ public_path('images/logo_sportify.png') }}" alt="Sportify">
            </div>
            <h1>Factura #{{ $pedido->id }}</h1>
        </div>

        <div class="info">
            <div class="section">
                <h3>Datos del Cliente</h3>
                <p><strong>Nombre:</strong> {{ $pedido->usuario->nombre }} {{ $pedido->usuario->apellidos }}</p>
                <p><strong>Dirección:</strong> {{ $pedido->direccion_envio }}</p>
                <p><strong>Email:</strong> {{ $pedido->usuario->email }}</p>
            </div>
            <div class="section">
                <h3>Detalles del Pedido</h3>
                <p><strong>Pedido ID:</strong> {{ $pedido->id }}</p>
                <p><strong>Fecha:</strong> {{ $pedido->fecha->format('d/m/Y') }}</p>
                <p><strong>Estado:</strong> {{ ucfirst($pedido->estado) }}</p>
            </div>
        </div>

        <table>
            <thead>
                <tr>
                    <th>Producto</th>
                    <th>Talla</th>
                    <th>Cantidad</th>
                    <th>Precio Unitario</th>
                    <th>IVA</th>
                    <th>Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($productos as $producto)
                    <tr>
                        <td>{{ $producto['nombre'] }}</td>
                        <td class="right">{{ $producto['talla'] }}</td>
                        <td class="right">{{ $producto['cantidad'] }}</td>
                        <td class="right">{{ $producto['precio_unitario'] }} €</td>
                        <td class="right">{{ $producto['iva'] }} €</td>
                        <td class="right highlight">
                            {{ number_format($producto['cantidad'] * $producto['precio_unitario'], 2) }} €</td>
                    </tr>
                @endforeach
                <tr class="total-row">
                    <td colspan="5" class="right">Total del Pedido</td>
                    <td class="right highlight">{{ number_format($pedido->total, 2) }} €</td>
                </tr>
            </tbody>
        </table>

        <div class="footer">
            <p>Gracias por tu compra en <strong>Sportify</strong>. Si tienes alguna duda, estamos a tu disposición.</p>
            <p class="address">Sportify | Calle Carrera, 12, Antequera, España | contacto@sportify.com</p>
        </div>
    </div>
</body>

</html>
