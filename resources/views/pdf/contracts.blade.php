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
            justify-content: flex-end;
            align-items: center;
            margin-bottom: 10px;
        }

        div.sign-container {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 10px;
        }

    </style>
</head>
<body>
    <h1>CONTRATO PRIVADO DE RECONOCIMIENTO DE DEUDA</h1>

    <div class="header">
        <p><strong>ITA</strong>,{{ \Carbon\Carbon::parse($date)->locale('es')->translatedFormat('d \d\e F \d\e Y') }}
        </p>
    </div>



    <p>
        Entre la empresa CRÉDITOS M.I, RUC 7160572-0 constituido en el domicilio en Tte. Victor Manuel Rolón Esq. Presidente Franco, quien en lo sucesivo del presente instrumento se denominará la EMPRESA, por una parte, y por la otra <strong>{{$client->full_name}}</strong> con Cédula de Identidad N°. <strong>{{$client->document}}</strong>,
        código de cliente N° {{$client->id}}, quien constituye domicilio en la ciudad de  {{ $client->city }}, {{ $client->address }} quien en lo sucesivo del presente instrumento se denominará el CLIENTE; ambos mayores de edad, hábiles para contratar y convienen en celebrar el presente CONTRATO PRIVADO DE RECONOCIMIENTO DE,
        que se regirá por las cláusulas y condiciones siguientes:
    </p>

    <p class="mt-2">
        <strong>PRIMERA:</strong> EL CLIENTE reconoce adeudar a LA EMPRESA la suma de
        <strong>Gs {{ number_format($credit->total_amount,0,',','.') }} ( GUARANIES {{ $amount_in_words }})</strong>, monto que la EMPRESA acepta sea abonado por el CLIENTE en cuotas parciales a cuenta, siendo la fecha de vencimiento para la cancelación del monto total adeudado el {{\Carbon\Carbon::parse($credit->end_date)->format('Y-m-d')}}.
    </p>

    <p class="mt-2">
        <strong>SEGUNDA:</strong> Se establece como cláusula especial que, en caso de incumplimiento de la obligación contraída en el plazo indicado en el contrato, la EMPRESA, se reservará el derecho de tomar medidas judiciales que correspondan. Para todos los efectos legales y judiciales del presente contrato, las partes se someten a la Jurisdicción y Competencia de los Tribunales de la ciudad de Ita, con expresa exclusión de cualquier otro y a dichos fines constituyen domicilio en los lugares indicados en el comienzo del presente instrumento y en las cuales serán válidas todas las notificaciones remitidas como si fueran hechas personalmente. Bajo las cláusulas y condiciones que anteceden, dan por formalizado el presente contrato cuyo fiel cumplimiento se obligan las partes conforme y con arreglo a derecho y en prueba de conformidad y aceptación suscriben en dos ejemplares del mismo tenor y a un solo efecto en el lugar y fecha indicados en el encabezamiento..
    </p>

    <p class="mt-4">En fe de conformidad, firman las partes:</p>

    <div class="sign-container">
                <div>
                    ………………………………………… <br>
                    {{ $client->full_name }} <br>
                    C.I. {{ $client->document }}
                </div>
                <div>
                    ………………………………………… <br>
                </div>

    </div>

</body>
</html>
