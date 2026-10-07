<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Eventos de Google Calendar</title>
</head>
<body>
<div>
    <h1>Eventos de Google Calendar</h1>
    <p>Correo electrónico del usuario: {{ $userEmail }}</p>

    @if ($events->count() > 0)
        <ul>
            @foreach ($events as $event)
                <li>{{ $event->getSummary() }}</li>
            @endforeach
        </ul>
    @else
        <p>No se encontraron eventos.</p>
    @endif
</div>
</body>
</html>
