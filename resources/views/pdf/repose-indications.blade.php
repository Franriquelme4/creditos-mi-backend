<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reposo PDF</title>
    <style>
        body {
            width: 210mm;
            padding: 20px;
            background: white;
            color: black;
            font-family: Arial, sans-serif;
            font-size: 14px;
        }

        .header {
            text-align: center;
            border-bottom: 2px solid black;
            margin-bottom: 15px;
            padding-bottom: 10px;
        }

        .logo {
            width: 120px;
            height: auto;
        }

        .letterhead-table {
            width: 100%;
            border-collapse: collapse;
        }

        .letterhead-table td {
            vertical-align: top;
        }

        .letterhead-info {
            font-size: 14px;
            text-align: left;
            padding-left: 10px;
        }

        .patient-info {
            font-size: 16px;
            font-weight: bold;
            margin-bottom: 10px;
        }

        .section-title {
            font-size: 16px;
            font-weight: bold;
            border-bottom: 1px solid black;
            padding-bottom: 5px;
            margin-bottom: 10px;
        }

        .content {
            text-align: justify;
        }
    </style>
</head>
<body>

    <!-- Encabezado con logo y datos -->
    <header class="header">
        <table class="letterhead-table">
            <tr>
                <td style="width: 30%;">
                    <img src="{{ public_path('creditos-mi-logo-horizontal.png') }}" alt="Logo" class="logo"/>
                </td>
                <td class="letterhead-info">
                    <p style="margin: 2px;">📍 Dirección: C. Tte Chena Molinas, Caraguatay</p>
                    <p style="margin: 2px;">📞 Teléfono: +595 976 987475</p>
                    <p style="margin: 2px;">✉️ Email: traumatologiasanmiguel@gmail.com</p>
                </td>
            </tr>
        </table>
    </header>

    <!-- Información del paciente -->
    <section>
        <p class="patient-info">
            Paciente: {{ $patient['name'] }} {{ $patient['last_name'] }} - {{ $patient['document'] }}
        </p>
    </section>

    <!-- Contenido de reposo -->
    <section>
        <p class="section-title">Reposo Médico</p>
        <pre class="content">
            {{-- Aquí puedes reemplazar con el contenido real --}}
            El paciente ha sido indicado a guardar reposo por razones médicas. Se recomienda seguir las indicaciones del médico tratante.
        </pre>
    </section>

</body>
</html>
