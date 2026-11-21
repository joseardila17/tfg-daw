<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Factura de Devolución #{{ $pedido->id }}</title>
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
            color: #e74c3c;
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
            color: #c0392b;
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
            <h1>Factura de Devolución #{{ $pedido->id }}</h1>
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
                    <th>Cant. Devuelta</th>
                    <th>Precio Unitario</th>
                    <th>IVA</th>
                    <th>Total</th>
                </tr>
            </thead>
            <tbody>
                @php $totalDevolucion = 0; @endphp
                @foreach ($productos as $producto)
                @php
                $subtotal = $producto['cantidad_devuelta'] * $producto['precio_unitario'];
                $totalDevolucion += $subtotal;
                @endphp
                <tr>
                    <td>{{ $producto['nombre'] }}</td>
                    <td class="right">{{ $producto['talla'] }}</td>
                    <td class="right">{{ $producto['cantidad_devuelta'] }}</td>
                    <td class="right">{{ $producto['precio_unitario'] }} €</td>
                    <td class="right">{{ $producto['iva'] }} €</td>
                    <td class="right highlight">{{ number_format($subtotal, 2) }} €</td>
                </tr>
                @endforeach
                <tr class="total-row">
                    <td colspan="5" class="right">Total Devuelto</td>
                    <td class="right highlight">{{ number_format($totalDevolucion, 2) }} €</td>
                </tr>
            </tbody>
        </table>

        <div class="footer">
            <p>Esta es la factura correspondiente a la devolución parcial o total de tu pedido en <strong>Sportify</strong>.</p>
            <p class="address">Sportify | Calle Carrera, 12, Antequera, España | contacto@sportify.com</p>
        </div>
    </div>
</body>

</html>