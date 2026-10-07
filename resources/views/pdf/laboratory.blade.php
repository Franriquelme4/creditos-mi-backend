<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reposo Médico - Clínica San Miguel</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            color: #333;
            line-height: 1.5;
        }
        .container {
            padding: 1cm;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            position: relative;
        }
        .header {
            display: flex;
            align-items: center;
            margin-bottom: 10px;
            border-bottom: 2px solid #003366;
            padding-bottom: 10px;
        }
        .logo {
            width: 100px;
            margin-right: 10px;
        }
        .clinic-info {
            flex-grow: 1;
        }
        .clinic-name {
            color: #003366;
            font-size: 18px;
            font-weight: bold;
            margin: 0 0 5px 0;
        }
        .info-line {
            margin: 2px 0;
            font-size: 12px;
        }
        .patient-section {
            margin-bottom: 10px;
            border-bottom: 1px solid #ddd;
            padding-bottom: 5px;
        }
        .patient-title {
            font-weight: bold;
            font-size: 14px;
        }
        .reposo-title {
            font-size: 14px;
            color: #003366;
            margin-top: 10px;
            margin-bottom: 5px;
            border-bottom: 1px solid #003366;
            padding-bottom: 5px;
        }
        .form-group {
            margin-bottom: 10px;
        }
        .form-row {
            display: flex;
            margin-bottom: 5px;
        }

        .text-area {
            height: 400px;
        }
        .form-label {
            font-weight: bold;
            width: 120px;
        }
        .form-field {
            flex-grow: 1;
            border-bottom: 1px dotted #999;
            min-height: 20px;
        }
        .text-area {
            width: 100%;
            min-height: 160px;
            border: none;
            margin: 5px 0;
        }
        .signature-section {
            margin-top: 30px;
            text-align: center;
        }
        .signature-line {
            width: 200px;
            border-top: 1px solid #333;
            margin: 30px auto 5px auto;
            padding-top: 5px;
        }
        .footer {
            position: absolute;
            bottom: 1cm;
            left: 1cm;
            right: 1cm;
            text-align: center;
            font-size: 10px;
            color: #777;
            border-top: 1px solid #ddd;
            padding-top: 5px;
        }

        pre {
            white-space: pre-wrap;
            word-wrap: break-word;
            font-family: "Courier New", monospace;
            font-size: 12px;
        }
        .clinic-info {
            text-align: center;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 2px;
        }

        .clinic-info h3,
        .clinic-info h4,
        .clinic-info h5,
        .clinic-info h6,
        .clinic-info span {
            margin: 0;
            padding: 0;
        }

        .clinic-info span {
            display: block;
            font-size: 10px;
        }

        .page-footer {
    position: absolute;
    bottom: 0;
    left: 0;
    width: 100%;
    text-align: center;
    font-weight: bold;
    color: black;
    font-size: 12px;
    padding: 0; /* Sin padding */
}

.page-footer h3,
.page-footer h4,
.page-footer h5,
.page-footer h6,
.page-footer span {
            margin: 0;
            padding: 0;
        }

        /* Adaptación para tamaño A5 */
        @page {
            size: A5;
            margin: 1cm;
        }

        @media print {
            .container {
                box-shadow: none;
                border: none;
            }
            body {
                padding: 0;
                background: white;
            }
            .header .logo {
                width: 100px; /* Ajusta el tamaño del logo */
            }
            .clinic-name {
                font-size: 16px;
            }
            .reposo-title {
                font-size: 14px;
            }
            .form-label {
                font-size: 12px;
            }
            .form-field {
                font-size: 12px;
            }
            .footer {
                font-size: 8px;
            }
            pre {
                font-size: 12px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div class="logo">
                <!-- Logo de la clínica -->
                <img src="{{ public_path('creditos-mi-logo-horizontal.png') }}" alt="Logo" class="logo"/>
            </div>
            <div class="clinic-info">
                <h3>TRAUMATOLOGIA SAN MIGUEL</h3>
                <h4>CIUDAD DE CARAGUATAY</h4>
                <h6>CIRUGIAS-FRACTURAS-COLOCACION DE PROTESIS-ARTROSIS</h6>
                <h6>DOLORES Y DEFORMIDADES DE COLUMNA-LESIONES DEPORTIVAS</h6>
                <h6>SERVICIO DE RADIOGRAFIAS DIGITALES</h6>
            </div>
        </div>

        <div class="patient-section">
            <span class="patient-title">Paciente:</span>
            <span class="form-field">{{$patient['name']}} {{$patient['last_name']}}</span>
        </div>

        <h2 class="reposo-title">Ordenes de laboratorio</h2>
        <div class="form-group">
            @foreach($laboratory_studies as $item)

            <pre><b> - {{ $item['name'] }}</b></pre>
           @endforeach
        </div>

        <div class="page-footer">
            <h5>TENIENTE CHENA ESQUINA PORVENIR</h5>
            <h5>CIUDAD DE CARAGUATAY</h5>
            <h4>TELEFONO: 0976987475</h4>
        </div>
    </div>
</body>
</html>
