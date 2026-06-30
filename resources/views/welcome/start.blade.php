@extends('layouts.app')
@section('title', "Ch'tacos | Menú Principal")
@section('content')

    <div class="container-title">
        <h1 class="title">¡Bienvenido a Chtaco!</h1>
    </div>
    <div class="container-description">
        <h2>Dale un vistazo a nuestro menu de Ch'Tacos </h2>
        <!-- <div class="container-inf">
            <p>Dale un vistazo a nuestro taqueria y pide tu orden, tambien contamos con servicios para eventos.</p>
        </div> -->
    </div>
    <div id="sec-menu">
        <div class="container-card">
            <div class="card" id="sec-tacos">
                <a href="{{ url('/pedidos-2') }}" target="_blank">
                    <img src="{{ asset('assets/image/pruebas.jpg') }}" alt="Producto-1">
                </a>
                <div class="card-info">
                    <h3>Tacos</h3>
                    <p>Deliciosos tacos al Pastor, Bistec(Asada), Campechanos, Suadero y Longaniza, con su verdura o si
                        gusta naturales.</p>
                </div>
            </div>
            <div class="card">
                <a href="{{ url('/pedidos-2') }}" target="_blank">
                    <img src="{{ asset('assets/image/prueba-2.jpg') }}" alt="Producto-2">
                </a>
                <div class="card-info" id="sec-gringas">
                    <h3>Gringas</h3>
                    <p>Contamos con gringas de pastor con su piña y queso si gusta verdura tambien, tambien con la carne de
                        suadero Bistec(Asada), Longaniza, suadero y si guta campechano.</p>
                </div>
            </div>
            <div class="card">
                <a href="{{ url('/pedidos-2') }}" target="_blank">
                    <img src="{{ asset('assets/image/prueba-3.jpg') }}" alt="Producto-3">
                </a>
                <div class="card-info" id="sec-alambres">
                    <h3>Alambres</h3>
                    <p>Servimos un platillo que sale 15 tacos, suficientes paar dos personas, se le hecha chile morron,
                        cebolla,
                        queso o asu gusto con la carne que guste.</p>
                </div>
            </div>
            <div class="card">
                <a href="{{ url('/pedidos-2') }}" target="_blank">
                    <img src="{{ asset('assets/image/prueba-4.jpg') }}" alt="Producto-4">
                </a>
                <div class="card-info" id="sec-tortas">
                    <h3>Tortas</h3>
                    <p>Servimos Tortas u tambien conocidas "Tortugas", contiene pastor, queso, piña y verdura o a su gusto,
                        tambien puede ser de suadero, Bistec(Asada), Longaniza y incluso de campechano.</p>
                </div>
            </div>
            <div class="card" id="sec-volcanes">
                <a href="{{ url('/pedidos-2') }}" target="_blank">
                    <img src="{{ asset('assets/image/prueba-5.jpg') }}" alt="Producto-5">
                </a>
                <div class="card-info">
                    <h3>Volcanes</h3>
                    <p>Los volcanes son muy ricas, la tortilla esta dorado, lleva carne de pastor, Bistec(Asada) o de la que
                        guste qeu le sirvamos, lleva una capa de queso y si es de pastor de le pone piña y verdura o
                        natural.
                    </p>
                </div>
            </div>
        </div>
    </div>

    <div class="horarios-container" id="sec-horario">
        <h2>Nuestro Horario es:</h2>
        <p>¡Esperamos tu visita!</p>

        <table class="tabla-horarios">
            <thead>
                <tr>
                    <th>Día</th>
                    <th>Horario</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>Lunes</td>
                    <td>17:00 - 10:30</td>
                </tr>
                <tr class="descanso">
                    <td>Martes</td>
                    <td>Cerrado</td>
                </tr>
                <tr>
                    <td>Miércoles</td>
                    <td>17:00 - 10:30</td>
                </tr>
                <tr>
                    <td>Jueves</td>
                    <td>17:00 - 10:30</td>
                </tr>
                <tr>
                    <td>Viernes</td>
                    <td>17:00 - 10:30</td>
                </tr>
                <tr>
                    <td>Sábado</td>
                    <td>17:00 - 10:30</td>
                </tr>
                <tr>
                    <td>Domingo</td>
                    <td>17:00 - 10:30</td>
                </tr>
            </tbody>
        </table>
    </div>
    <div id="sec-ubicacion">
        <div class="container-description">
            <h2>¿En donde nos ubicamos?</h2>
            <div class="container-inf">
                <p>Nos ubicamos por las paradas de taxis de la desviación, enfrende de la tienda "Micelanea Mari" en Zozea,
                    Alfajayucan, Hidalgo.</p>
            </div>
        </div>
        <div class="container-maps">
            <iframe
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3725.2128522365283!2d-99.36489552504847!3d20.44861938106208!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x85d1dd0042723ddd%3A0xc4a7f15b247eda91!2sCh'tacos!5e0!3m2!1ses-419!2smx!4v1712534400000!5m2!1ses-419!2smx"
                width="100%" height="450" style="border:0;" allowfullscreen="" loading="lazy"
                referrerpolicy="no-referrer-when-downgrade">
            </iframe>
        </div>
        <div class="container-btn-maps">
            <a href="https://www.google.com/maps/place/Ch'tacos/@20.4486177,-99.3642756,17z/data=!4m6!3m5!1s0x85d3dd00427238dd:0xc4a7f15b247eda91!8m2!3d20.4486194!4d-99.3623206!16s%2Fg%2F11xccm6mmf?entry=ttu&g_ep=EgoyMDI2MDQwNS4wIKXMDSoASAFQAw%3D%3D"
                target="_blank" class="btn-simple">
                Abrir en Google Maps
            </a>
        </div>
    </div>

    <div class="container-description" id="sec-contacto">
        <h2>Contáctanos:</h2>
        <div class="container-inf">
            <p>Llámanos para hacer pedidos a domicilio o para anticipar tus eventos.</p>
        </div>
        <div class="contact-links-container">
            <a href="https://www.facebook.com/share/1EZZAyDj6i/" target="_blank" class="contact-item-simple">
                <div class="icon-circle">
                    <i class="fa-brands fa-facebook-f" style="color: #1877F2;"></i>
                </div>
                <span class="text-content">facebook: <strong>Chtaco Desviacion Alf</strong></span>
            </a>

            <a href="https://wa.me/527721043761" target="_blank" class="contact-item-simple">
                <div class="icon-circle">
                    <i class="fa-brands fa-whatsapp" style="color: #25D366;"></i>
                </div>
                <span class="text-content">WhatsApp: <strong>772 104 3761</strong></span>
            </a>
        </div>
    </div>
    <footer class="main-footer">
        <div class="footer-container">
            <div class="footer-section">
                <h2 class="footer-logo">Ch'tacos</h2>
                <p>El sabor que te deja un buen sabor de boca.</p>
            </div>

            <div class="footer-section">
                <h3>Horarios</h3>
                <p>Miércoles a Lunes: 17:00 - 00:00</p>
                <p>Martes: <strong>Cerrado</strong></p>
            </div>

            <div class="footer-section">
                <h3>Contacto</h3>
                <p><i class="fa-brands fa-whatsapp"></i> 772 104 3761</p>
                <p><i class="fa-solid fa-location-dot"></i> Zozea, Hidalgo</p>
            </div>
        </div>

        <div class="footer-bottom">
            <p>&copy; 2026 Ch'tacos - Todos los derechos reservados.</p>
        </div>
    </footer>

    <script src="{{ asset('js/script.js') }}"></script>
@endsection