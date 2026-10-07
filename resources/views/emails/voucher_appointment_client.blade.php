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
        Hola, <b>{{ $client_name }}</b> es un gusto atenderle, hemos reservado una cita para poder recibir sus requerimientos.
    </div>
    <div style="margin-top: 1rem; text-align: justify;">
        Usted será atendido(a) por nuestro asesor comercial <b>{{ $comercial_name }}. En el siguiente horario (Zona Horaria {{ $client_timezone}})</b>
    </div>
    <div style="margin-top: 1rem;">
        <span><b>Fecha:</b></span>
        <span>{{ $client_date }}</span>
    </div>
    <div style="margin-top: 1rem;">
        <span><b>Hora:</b></span>
        <span>{{ $client_hour }}</span>
    </div>
    <div>
        <center>
            <a href="{{ $link}}" target="_blank" style="text-decoration:none">
                <div style="background-color: #1A5276; border-radius: 6px; box-shadow: 2px 2px #000; margin-top: 1rem; width: 50%; color: #FFF; padding: 5px; cursor: pointer;">
                    Enlace de Reunión
                </div>
            </a>
        </center>
    </div>
    <div style="margin-top: 1.5rem"><b>Le sugerimos lo siguiente para tener una comunicación efectiva con nuestro asesor.</b></div>
    <div style="margin-top: 1rem">
        <ul>
            <li>Verificar el correcto funcionamiento de sonido en su equipo.</li>
            <li>Poseer un micrófono y verificar su funcionamiento.</li>
            <li>Realizar un resumen de sus requerimientos previo a la reunión.</li>
        </ul>
    </div>
</div>
{{-- @component('mail::legend')@endcomponent --}}

@endcomponent
