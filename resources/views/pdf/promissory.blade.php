<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Contrato {{ $credit->id ?? '' }}</title>
    <style>
        body  { font-family: DejaVu Sans, sans-serif; font-size: 12px; line-height: 1.4; }
        h1    { text-align: center; font-size: 16px; margin-bottom: 10px; }
        .mt-2 { margin-top: 0.5rem; }
        .mt-4 { margin-top: 1rem; }
        .sign { margin-top: 60px; text-align: center; }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 10px;
        }

        .sign-container {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 10px;
        }

    </style>
</head>
<body>

    <h1>PAGARÉ A LA ORDEN</h1>
    <div class="header">
        <p><strong>Nº</strong>, 1/1</p>
        <p><strong>Credito Nº</strong>, {{ $credit->id }}</p>
        <p><strong>GS</strong>, {{ number_format($credit->total_amount,0,',','.') }}</p>
    </div>

    <div class="header">
        <p><strong>Fecha de emision</strong>, {{ \Carbon\Carbon::parse($date)->locale('es')->translatedFormat('d \d\e F \d\e Y') }}</p>
        <p><strong>Fecha de vencimiento</strong>, {{ \Carbon\Carbon::parse($credit->end_date)->locale('es')->translatedFormat('d \d\e F \d\e Y') }}</p>
    </div>

    <p>
        El día {{ \Carbon\Carbon::parse($date)->locale('es')->translatedFormat('d \d\e F \d\e Y') }}
        pagare(mos)solidariamente, libre de gastos y sin protesto a CRÉDITOS M.I o a su orden, en el domicilio de este, en Tte. Victor Manuel Rolón Esq. Presidente Franco,
        la cantidad de GUARANIES {{ $amount_in_words }}. Por igual valor recibido en efectivo a mi(nuestra) entera satisfacción. En caso de que este documento no fuese abonado el día de su
        vencimiento, el (los) deudor(es)se constituirán en mora; y, sin intimación judicial ni extrajudicial de pagos, será aplicado automáticamente un interés moratorio que será calculado
        en base a las tasas máximas de interés activa efectiva establecidas por el Banco Central del Paraguay para créditos de consumo devengadas al mes anterior a
        la constitución de la obligación. Dicho interés más un interés punitorio del treinta por ciento será aplicado por cada día de atraso y hasta el día del efectivo pago inclusive.
        Con el pago de los intereses mencionados no se entiende extinguida la obligación principal ni implicará novación. Así mismo, por el presente instrumento, el (los) deudor(es) autorizan
        a la consulta como a la inclusión a la base de datos de Informconf con el simple vencimiento de la obligación conforme a lo establecido en la Ley 1682/01, como también para que se pueda
        proveer la información a terceros interesados. A todos los efectos legales acepto(amos) la jurisdicción y competencia de los Tribunales de la Ciudad de ITA, con expresa exclusión de cualquier otro, y a
        dichos fines constituyen domicilio en los indicados al pie del presente instrumento y donde serán válidas todas las notificaciones remitidas como si hubieran sido hechas personalmente.
    </p>

    <div class="sign-container">
        <div>
            DEUDOR: ………………………………………… <br>
            NOMBRE: {{ $client->full_name }} <br>
            CEDULA DE IDENTIDAD: {{ $client->document }} <br>
            DOMICILIO: {{ $client->city }} - {{ $client->address }} <br>
        </div>
        <div>
            DEUDOR: ………………………………………… <br>
            NOMBRE:  <br>
            CEDULA DE IDENTIDAD:  <br>
            DOMICILIO:  <br>
        </div>
    </div>
</body>
</html>
