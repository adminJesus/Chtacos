<!DOCTYPE html>
<html lang="es-mx">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', "Ch'tacos")</title>

    <link rel="stylesheet" href="{{asset('assets/css/modals.css')  }}">
    <link rel="stylesheet" href="{{ asset('assets/css/global.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        /* Estilos para tu menú de navegación superior rápido */
        .navbar-chtacos {
            background-color: #e6c11e7c;
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: sticky;
            top: 0;
            z-index: 1000;
            box-shadow: 0 4px 10px #f8cb00de;
        }

        .navbar-brand {
            color: #ffffff;
            font-weight: bold;
            font-size: 45px;
            text-decoration: none;
        }

        .navbar-menu {
            display: flex;
            gap: 20px;
        }

        .navbar-link {
            color: #ffffff;
            text-decoration: none;
            font-size: 25px;
            font-weight: bold;
            transition: color 0.3s;
        }

        .navbar-link:hover {
            color: #FE7122;
        }
    </style>
</head>

<body>
    <nav class="navbar-chtacos">
        <a href="{{ url('/') }}" class="navbar-brand">Ch'tacos</a>
        <div class="navbar-menu">
            <a href="#sec-menu" class="navbar-link">Menú</a>
            <a href="#sec-horario" class="navbar-link">Horario</a>
            <a href="#sec-ubicacion" class="navbar-link">Nos Ubicamos</a>
            <a href="#sec-contacto" class="navbar-link">Contacto</a>
            <a href="#" id="modals" class="navbar-link" style="color: #ffee00;">🛒 Hacer Pedido</a>
        </div>
    </nav>
    @yield('content')
    <!-- VENTANA EMERGENTE SÓLO CON CÓDIGO QR -->
    <div id="modal-pedido" class="modal-overlay">
        <div class="modal-content modal-qr-only">
            <span id="btn-cerrar-modal" class="modal-close">&times;</span>

            <h2><i class="fa-brands fa-whatsapp" style="color: #25D366;"></i> Escanea QR de WhatsApp</h2>
            <p>Escanea el código QR con la cámara de tu celular para abrir nuestro chat y hacer pedido o para contratarnos para sus eventos.</p>

            <div class="qr-container">
                <!-- NOTA: Cambia el número 521234567890 por el tuyo real (mantén el 52 si es de México) -->
                <img src="https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=https://wa.me/527721043761?text=Hola%20Ch'tacos,%20quiero%20hacer%20un%20pedido!"
                    alt="QR WhatsApp Ch'tacos">
            </div>

            <p class="qr-subtext">¡Listo para tomar tu orden!</p>
        </div>
    </div>

    <script src="{{ asset('assets/js/pedidosModals.js') }}"></script>
</body>

</html>