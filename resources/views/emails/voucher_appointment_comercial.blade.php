@component('mail::message',['add_footer' => false, 'add_header' => false ])
<!-- JavaScript Bundle with Popper -->
<!-- CSS only -->
<div style="border: solid #CCC 1px; max-width: 100%; border-radius: 5px; padding: 20px;">
    <div>
        <center>
            <img src="https://elipse.ai/wp-content/uploads/2021/05/Elipse-Logo.png" style="width: 45%;">
        </center>
    </div>
    <div style="margin-top: 1.5rem; text-align: justify;">
        Hola, <b>{{ $comercial_name }}</b> se le ha asignado una reserva para atender a un posible cliente potencial.
        La persona que debe atender responde al nombre de {{ $comercial_name }}.
    </div>
    <div style="margin-top: 1rem; text-align: justify; font-weight: bold;">
        Los datos de la cita son los siguientes. (Zona Horaria {{ $comercial_timezone }})</b>
    </div>
    <div style="margin-top: .5rem;">
        <span><b>Fecha:</b></span>
        <span>{{ $date }}</span>
    </div>
    <div style="margin-top: .5rem;">
        <span><b>Hora:</b></span>
        <span>{{ $hour }}</span>
    </div>
    <div style="margin-top: 2rem; text-align: justify; font-weight: bold;">
        Horario del cliente. (Zona Horaria {{ $client_timezone }})</b>
    </div>
    <div style="margin-top: .5rem;">
        <span><b>Cliente:</b></span>
        <span>{{ $client_name }}</span>
    </div>
    <div style="margin-top: .5rem;">
        <span><b>Correo electrónico:</b></span>
        <span>{{ $client_email }}</span>
    </div>
    <div style="margin-top: .5rem;">
        <span><b>Fecha:</b></span>
        <span>{{ $client_date }}</span>
    </div>
    <div style="margin-top: .5rem;">
        <span><b>Hora:</b></span>
        <span>{{ $client_hour }}</span>
    </div>
    <div>
        <center>
            <a href="{{ $link }}" target="_blank" style="text-decoration:none">
                <div style="background-color: #1A5276; border-radius: 6px; box-shadow: 2px 2px #000; margin-top: 1rem; width: 50%; color: #FFF; padding: 5px; cursor: pointer;">
                    Enlace de Reunión
                </div>
            </a>
        </center>
    </div>
    <div style="margin-top: 1.5rem"><b>Le recordamos lo siguiente para tener una comunicación efectiva con nuestro posible cliente.</b></div>
    <div style="margin-top: 1rem">
        <ul>
            <li>Verificar el correcto funcionamiento de sonido en su equipo.</li>
            <li>Poseer un micrófono y verificar su funcionamiento.</li>
            <li>Mantener la cámara encendida para dar una buena impresión al posible cliente.</li>
        </ul>
    </div>
</div>
{{-- @component('mail::legend')@endcomponent --}}

@endcomponent
