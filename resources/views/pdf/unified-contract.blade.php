<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Contrato {{ $credit->id ?? '' }}</title>
    <style>
        @page {
            size: legal;
            margin: 1cm 1.5cm;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 10px;
            line-height: 1.3;
            margin: 0;
            padding: 0;
        }

        h1 {
            text-align: center;
            font-size: 13px;
            margin-bottom: 10px;
            page-break-after: avoid;
            font-weight: bold;
        }

        .mt-2 { margin-top: 6px; }
        .mt-4 { margin-top: 10px; }
        .mb-4 { margin-bottom: 8px; }

        .header {
            text-align: right;
            margin-bottom: 8px;
            font-size: 10px;
        }

        .header-promissory {
            margin-bottom: 8px;
            width: 100%;
        }

        .header-promissory table {
            width: 100%;
            border-collapse: collapse;
        }

        .header-promissory td {
            padding: 2px 4px;
            font-size: 12px;
        }

        .header-promissory .left {
            text-align: left;
        }

        .header-promissory .center {
            text-align: center;
        }

        .header-promissory .right {
            text-align: right;
        }

        .sign-container {
            margin-top: 100px;
            margin-bottom: 10px;
            width: 100%;
            page-break-inside: avoid;
        }

        .sign-container table {
            width: 100%;
            border-collapse: collapse;
        }

        .sign-container td {
            width: 50%;
            text-align: center;
            vertical-align: top;
            padding: 8px 5px;
            font-size: 12px;
        }

        .sign-container-promissory {
            margin-top: 20px;
            margin-bottom: 10px;
            width: 100%;
            page-break-inside: avoid;
        }

        .sign-container-promissory table {
            width: 100%;
            border-collapse: collapse;
        }

        .sign-container-promissory td {
            width: 50%;
            vertical-align: top;
            font-size: 12px;
        }

        p {
            text-align: justify;
            margin-bottom: 8px;
            font-size: 11px;
            line-height: 1.4;
        }

        strong {
            font-weight: bold;
        }

        /* Table styling for better layout */
        table {
            border: none;
        }

        td {
            border: none;
        }

        .text-left {
            text-align: left;
        }

        /* Page break control */
        .contract-section {

        }

        .promissory-section {

        }

        /* Optimize space for oficio paper */
        .header p {
            margin-bottom: 3px;
        }

        /* Adjust signature section for better spacing */
        .sign-container td strong {
            font-size: 9px;
        }

        /* Ensure proper spacing between sections */
        .section-divider {
            margin: 15px 0;
        }
    </style>
</head>
<body>
    <!-- CONTRACT SECTION -->
    <div class="contract-section">
        <h1>CONTRATO PRIVADO DE RECONOCIMIENTO DE DEUDA</h1>

        <div class="header">
            <p style="text-align: right;"><strong>ITA</strong>, {{ \Carbon\Carbon::parse($date)->locale('es')->translatedFormat('d \d\e F \d\e Y') }}</p>
        </div>

        <p>
            Entre la empresa CRÉDITOS M.I, RUC 7160572-0 constituido en el domicilio en Tte. Victor Manuel Rolón Esq. Presidente Franco, quien en lo sucesivo del presente instrumento se denominará la EMPRESA, por una parte, y por la otra <strong>{{$client->full_name}}</strong> con Cédula de Identidad N°. <strong>{{$client->document}}</strong>,
            código de cliente N° {{$client->id}}, quien constituye domicilio en la ciudad de {{ $client->city }}, {{ $client->address }} quien en lo sucesivo del presente instrumento se denominará el CLIENTE; ambos mayores de edad, hábiles para contratar y convienen en celebrar el presente CONTRATO PRIVADO DE RECONOCIMIENTO DE,
            que se regirá por las cláusulas y condiciones siguientes:
        </p>

        <p class="mt-2">
            <strong>PRIMERA:</strong> EL CLIENTE reconoce adeudar a LA EMPRESA la suma de
            <strong>Gs {{ number_format($credit->total_amount,0,',','.') }} ( GUARANIES {{ $amount_in_words }})</strong>, monto que la EMPRESA acepta sea abonado por el CLIENTE en cuotas parciales a cuenta, siendo la fecha de vencimiento para la cancelación del monto total adeudado el {{\Carbon\Carbon::parse($credit->end_date)->format('d/m/Y')}}.
        </p>

        <p class="mt-2">
            <strong>SEGUNDA:</strong> Se establece como cláusula especial que, en caso de incumplimiento de la obligación contraída en el plazo indicado en el contrato, la EMPRESA, se reservará el derecho de tomar medidas judiciales que correspondan. Para todos los efectos legales y judiciales del presente contrato, las partes se someten a la Jurisdicción y Competencia de los Tribunales de la ciudad de Ita, con expresa exclusión de cualquier otro y a dichos fines constituyen domicilio en los lugares indicados en el comienzo del presente instrumento y en las cuales serán válidas todas las notificaciones remitidas como si fueran hechas personalmente. Bajo las cláusulas y condiciones que anteceden, dan por formalizado el presente contrato cuyo fiel cumplimiento se obligan las partes conforme y con arreglo a derecho y en prueba de conformidad y aceptación suscriben en dos ejemplares del mismo tenor y a un solo efecto en el lugar y fecha indicados en el encabezamiento.
        </p>

        <p class="mt-4">En fe de conformidad, firman las partes:</p>

        <div class="sign-container">
            <table>
                <tr>
                    <td>
                        ………………………………………… <br>
                        {{ $client->full_name }} <br>
                        C.I. {{ $client->document }}
                    </td>
                    <td>
                        ………………………………………… <br>
                        {{ $credit->codebtor_name }} <br>
                        @if($credit->codebtor_document) C.I. {{ $credit->codebtor_document }} @endif
                    </td>
                </tr>
            </table>
        </div>
    </div>

    <!-- PROMISSORY NOTE SECTION - NEW PAGE -->
    <div class="promissory-section">
        <h1>PAGARÉ A LA ORDEN</h1>

        <div class="header-promissory">
            <table>
                <tr>
                    <td class="left"><strong>Nº</strong> 1/1</td>
                    <td class="center"><strong>Crédito Nº</strong> {{ $credit->id }}</td>
                    <td class="right"><strong>GS</strong> {{ number_format($credit->total_amount,0,',','.') }}</td>
                </tr>
            </table>
        </div>

        <div class="header-promissory mb-4">
            <table>
                <tr>
                    <td class="left"><strong>Fecha de emisión:</strong> {{ \Carbon\Carbon::parse($date)->locale('es')->translatedFormat('d \d\e F \d\e Y') }}</td>
                    <td class="right"><strong>Fecha de vencimiento:</strong> {{ \Carbon\Carbon::parse($credit->end_date)->locale('es')->translatedFormat('d \d\e F \d\e Y') }}</td>
                </tr>
            </table>
        </div>

        <p>
            El día {{ \Carbon\Carbon::parse($credit->end_date)->locale('es')->translatedFormat('d \d\e F \d\e Y') }}
            pagare(mos) solidariamente, libre de gastos y sin protesto a CRÉDITOS M.I o a su orden, en el domicilio de este, en Tte. Victor Manuel Rolón Esq. Presidente Franco,
            la cantidad de GUARANIES {{ $amount_in_words }}. Por igual valor recibido en efectivo a mi(nuestra) entera satisfacción. En caso de que este documento no fuese abonado el día de su
            vencimiento, el (los) deudor(es) se constituirán en mora; y, sin intimación judicial ni extrajudicial de pagos, será aplicado automáticamente un interés moratorio que será calculado
            en base a las tasas máximas de interés activa efectiva establecidas por el Banco Central del Paraguay para créditos de consumo devengadas al mes anterior a
            la constitución de la obligación. Dicho interés más un interés punitorio del treinta por ciento será aplicado por cada día de atraso y hasta el día del efectivo pago inclusive.
            Con el pago de los intereses mencionados no se entiende extinguida la obligación principal ni implicará novación. Así mismo, por el presente instrumento, el (los) deudor(es) autorizan
            a la consulta como a la inclusión a la base de datos de Informconf con el simple vencimiento de la obligación conforme a lo establecido en la Ley 1682/01, como también para que se pueda
            proveer la información a terceros interesados. A todos los efectos legales acepto(amos) la jurisdicción y competencia de los Tribunales de la Ciudad de ITA, con expresa exclusión de cualquier otro, y a
            dichos fines constituyen domicilio en los indicados al pie del presente instrumento y donde serán válidas todas las notificaciones remitidas como si hubieran sido hechas personalmente.
        </p>

        <div class="sign-container-promissory">
            <table>
                <tr>
                    <td class="text-left">
                        <strong>DEUDOR:</strong> ………………………………………… <br>
                        NOMBRE:<strong>{{ $client->full_name }}</strong> <br>
                        CÉDULA DE IDENTIDAD:{{ $client->document }} <br>
                        DOMICILIO:{{ $client->city }} - {{ $client->address }} <br>
                    </td>
                    <td class="text-left">
                        <strong>CODEUDOR:</strong> ………………………………………… <br>
                        NOMBRE: {{ $credit->codebtor_name }} <br>
                        CÉDULA DE IDENTIDAD: {{ $credit->codebtor_document }} <br>
                        DOMICILIO: {{ $credit->codebtor_address }} <br>
                    </td>
                </tr>
            </table>
        </div>
    </div>
</body>
</html>
