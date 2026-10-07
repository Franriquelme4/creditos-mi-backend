
<html lang="es">


<link rel="stylesheet" href="{{ asset('css/styles-form.css') }}">


<head>
    <meta charset="UTF-8">
    <style>
        /* Estilos generales */
        body,
        html {
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
            width: 80vw;
        }

        * {
            font-size: 4pt !important;
        }

        /* Dimensiones A4 */
        @page {
            size: A4;
            margin: 0.5cm;
        }

        .page {
            width: 20cm;
            height: 28.7cm;
            margin: 0 auto;
            position: relative;
            box-sizing: border-box;
            overflow: hidden;
        }

        /* Estilos del formulario */
        .section-header {
            background-color: #004D73;
            color: white;
            padding: 3px 5px;
            font-size: 6pt;
            font-weight: bold;
            margin: 0;
        }

        .form-section {
            border: 1px solid #000;
        }

        .form-content {
            padding: 5px;
            border: 1px solid #000;
        }

        .field-label {
            color: #004D73;
            font-weight: bold;
            margin-bottom: 1px;
            font-size: 7pt;
        }

        .text-line {
            border-bottom: 1px solid #000;
            display: inline-block;
            height: 12px;
        }

        .full-width-line {
            width: 95%;
        }

        .half-width-line {
            width: 45%;
        }

        .sub-text {
            font-size: 8pt;
            color: #000;
            margin: 1px 0 3px 0;
        }

        .diagnosticos {
            display: flex;
            justify-content: space-between;
            margin: 2px 0;
        }

        .diagnostico-line {
            flex: 1;
            border-bottom: 1px solid #000;
            margin: 0 5px;
            height: 6px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 5px;
            font-size: 5.5pt;
        }

        td {
            border: 1px solid #000;
            padding: 3px;
        }

        .codigo {
            width: 60px;
            text-align: center;
        }

        .input-box {
            border: 1px solid #000;
            width: 25px;
            height: 20px;
            display: inline-block;
            margin-left: 5px;
        }

        .important-section {
            padding: 3px;
            text-align: center;
        }

        .align-items-center {
            display: flex;
            align-items: center;
        }

        .important-title {
            font-weight: bold;
            color: #004D73;
            font-size: 5.5pt;
        }

        .important-text {
            color: #004D73;
            font-weight: bold;
            margin: 2px 0;
            font-size: 4pt;
        }

        .footer-banner {
            background-color: #004D73;
            color: white;
            text-align: center;
            padding: 3px 0;
            font-weight: bold;
            font-size: 5.5pt;
        }

        .document-footer {
            display: flex;
            justify-content: space-between;
            padding: 5px;
        }

        .document-code {
            color: #004D73;
            font-size: 7pt;
            font-weight: bold;
        }

        .print-date {
            color: #004D73;
            text-align: right;
            font-size: 4pt;
            align-self: center;
        }

        .vertical-text {
            writing-mode: vertical-rl;
            transform: rotate(180deg);
            text-align: center;
            color: #004D73;
            font-size: 4pt;
            position: absolute;
            right: 0;
            top: 40%;
            padding: 3px;
        }

        .form-row {
            width: 100%;
            margin-bottom: 10px;
            display: flex;
            align-items: center;
        }

        .label {
            color: #004D73;
            font-weight: bold;
            font-size: 12px;
        }

        .field-line {
            flex-grow: 1;
            border-bottom: 1px solid #004D73;
            height: 1px;
            margin: 0 5px;
        }

        .name-fields {
            display: flex;
            width: 100%;
            justify-content: space-between;
        }

        .name-field {
            flex: 1;
            text-align: center;
            font-size: 10px;
            padding: 0 5px;
        }

        .carnet-container {
            display: flex;
            align-items: center;
            margin-top: 5px;
        }

        .carnet-label {
            color: #004D73;
            font-weight: bold;
            font-size: 12px;
            margin-right: 10px;
        }

        .d-flex {
            display: flex;
        }

        tr>td>b {
            color: #004D73;
            font-weight: bold;
            font-size: 4pt !important;
        }

        .carnet-boxes {
            display: flex;
            margin-right: 0px;
        }

        .dpi-label {
            color: #004D73;
            font-weight: bold;
            font-size: 12px;
            margin: 0 10px;
        }

        .dpi-boxes {
            display: flex;
        }

        .box {
            width: 14px;
            height: 14px;
            border: 1px solid #004D73;
            margin-right: 2px;
        }

        .marcado {
        background-color: rgb(0, 0, 0); /* Fondo amarillo para resaltar */
        font-weight: bold; /* Texto en negrita */
    }


        .text-line {
        display: inline-block;
        border: none;
        border-bottom: 1px solid #004D73;
        height: 1em;
        margin-right: 10px;
        width: 150px; /* ajustable */
        font-size: 20px;
        font: bold

        }

        .marca-de-agua {
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 50%;
            opacity: 0.3;
            z-index: -1;
        }

        td {
            padding: 0px 10px;
            height: 10px;
        }


        /* Estilos para impresión */
        @media print {
            body {
                width: 100%;
                height: 100%;
                margin: 0;
                padding: 0;
            }

            .page {
                margin: 0cm;
                border: none;
                width: 100%;
                height: 100%;
                padding: 0.5cm;
                box-shadow: none;
            }

            /* Ocultar elementos no deseados al imprimir */
            @page {
                size: A4;
                margin: 0.8cm;
            }

            /* Asegurar que no haya saltos de página inesperados */
            .form-section {
                page-break-inside: avoid;
            }
        }
    </style>
</head>

<body style="margin: 40px">
<img src="{{ public_path('creditos-mi-logo-horizontal.png') }}" alt="Logo" class="marca-de-agua"/>
    <div class="section-header">SECCION A. Información que debe ser completada por el Paciente</div>
        <div class="form-content">
            <div class="form-row mt-5">
                <div class="form-row-label">
                    CORREO ELECTRONICO:<div class="text-line">{{$patient['email']}}</div>No. CELULAR: <div class="text-line">{{$patient['phone']}}</div>
                </div>
            </div>

            <div class="form-row">
                <div class="form-row-label mb-3">
                NOMBRE DEL ASEGURADO TITULAR<div class="text-line">{{$patient['name']}} {{$patient['last_name']}}</div> NOMBRE COMPLETO DEL PACIENTE <div class="text-line"> {{$patient['name']}} {{$patient['last_name']}} </div>
                </div>
            </div>

        </div>
    </div>

    <div class="section-header">SECCION B. Información que debe ser completada por el Médico Tratante</div>
    <div class="form-content">
        <div class="form-row mb-3 mt-5">
            <div class="form-row-label">
            1. FECHA DE EMISION DE SOLICITUD<div class="text-line">{{$date}}</div>
        </div>

        {{-- <div class="form-row mb-3">
            <div class="form-row-label">
            2. DIAGNÓSTICOS <div class="text-line" style="border-bottom: 0px; width: 30px"></div> 1. <div class="text-line">         </div>
            2. <div class="text-line">         </div>3. <div class="text-line">         </div>4. <div class="text-line">         </div>
            </div>
        </div> --}}
    </div>

    <div class="form-section">
        <div class="section-header">SOLO PUEDE ORDENAR PRUEBAS RELACIONADOS CON LOS DIAGNÓSTICOS INDICADOS</div>
        <table>
            <tr>
                <td>Hematología Completa</td>
                <td class="codigo">85031</td>
                <td class="{{ in_array('85031', $laboratory_studies) ? 'marcado' : '' }}">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                <td>Ácido Úrico</td>
                <td class="codigo">84555</td>
                <td class="{{ in_array('84555', $laboratory_studies) ? 'marcado' : '' }}">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                <td>Digoxina</td>
                <td class="codigo">80162</td>
                <td class="{{ in_array('80162', $laboratory_studies) ? 'marcado' : '' }}">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
            </tr>
            <tr>
                <td>Clasificación de Anemia</td>
                <td class="codigo">85021</td>
                <td class="{{ in_array('85021', $laboratory_studies) ? 'marcado' : '' }}">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                <td>Nitrógeno de Urea</td>
                <td class="codigo">84520</td>
                <td class="{{ in_array('84520', $laboratory_studies) ? 'marcado' : '' }}">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                <td>Anticuerpo Amebas (HIA)</td>
                <td class="codigo">86753</td>
                <td class="{{ in_array('86753', $laboratory_studies) ? 'marcado' : '' }}">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
            </tr>
            <tr>
                <td>Form. Leucocitaria</td>
                <td class="codigo">85009</td>
                <td class="{{ in_array('85009', $laboratory_studies) ? 'marcado' : '' }}">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                <td>Creatinina</td>
                <td class="codigo">82565</td>
                <td class="{{ in_array('82565', $laboratory_studies) ? 'marcado' : '' }}">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                <td>Anticuerpo Rubeola IGG</td>
                <td class="codigo">86762</td>
                <td class="{{ in_array('86762', $laboratory_studies) ? 'marcado' : '' }}">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
            </tr>
            <tr>
                <td>Glóbulos Blancos</td>
                <td class="codigo">85048</td>
                <td  class="{{ in_array('85048', $laboratory_studies) ? 'marcado' : '' }}">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                <td><b>PANCREATICA</b></td>
                <td class="codigo"></td>
                <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                <td>Anticuerpo Rubeola IGM</td>
                <td class="codigo">867651</td>
                <td class="{{ in_array('867651', $laboratory_studies) ? 'marcado' : '' }}">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
            </tr>
            <tr>
                <td>Glóbulos Rojos</td>
                <td class="codigo">85041</td>
                <td class="{{ in_array('85041', $laboratory_studies) ? 'marcado' : '' }}">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                <td>Glucosa Ayunas</td>
                <td class="codigo">82947</td>
                <td class="{{ in_array('82947', $laboratory_studies) ? 'marcado' : '' }}">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                <td>Citomegalovirus IGG</td>
                <td class="codigo">86644</td>
                <td class="{{ in_array('86644', $laboratory_studies) ? 'marcado' : '' }}">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
            </tr>
            <tr>
                <td>Gota Gruesa</td>
                <td class="codigo">87207</td>
                <td class="{{ in_array('87207', $laboratory_studies) ? 'marcado' : '' }}">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                <td>Glucosa 2 HPP</td>
                <td class="codigo">82950</td>
                <td class="{{ in_array('82950', $laboratory_studies) ? 'marcado' : '' }}">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                <td>Citomegalovirus IGM</td>
                <td class="codigo">86645</td>
                <td class="{{ in_array('86645', $laboratory_studies) ? 'marcado' : '' }}">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
            </tr>
            <tr>
                <td>Hematocrito</td>
                <td class="codigo">85014</td>
                <td class="{{ in_array('85014', $laboratory_studies) ? 'marcado' : '' }}">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                <td>Hemoglobina Glicosilada</td>
                <td class="codigo">83036</td>
                <td class="{{ in_array('83036', $laboratory_studies) ? 'marcado' : '' }}">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                <td>FTA-abs</td>
                <td class="codigo">86781</td>
                <td class="{{ in_array('86781', $laboratory_studies) ? 'marcado' : '' }}">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
            </tr>
            <tr>
                <td>Hemoglobina</td>
                <td class="codigo">85018</td>
                <td class="{{ in_array('85018', $laboratory_studies) ? 'marcado' : '' }}">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                <td>Curva Tolerancia Glucosa 3 horas</td>
                <td class="codigo">82951</td>
                <td class="{{ in_array('82951', $laboratory_studies) ? 'marcado' : '' }}">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                <td>Hepatitis B Antigeno</td>
                <td class="codigo">86287</td>
                <td class="{{ in_array('86287', $laboratory_studies) ? 'marcado' : '' }}">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
            </tr>
            <tr>
                <td>Recuento de Eosinofilos</td>
                <td class="codigo">85012</td>
                <td class="{{ in_array('85012', $laboratory_studies) ? 'marcado' : '' }}">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                <td>Curva Tolerancia Glucosa 5 horas</td>
                <td class="codigo">829511</td>
                <td class="{{ in_array('829511', $laboratory_studies) ? 'marcado' : '' }}">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                <td>Hepatitis B Anticuerpo</td>
                <td class="codigo">86291</td>
                <td class="{{ in_array('86291', $laboratory_studies) ? 'marcado' : '' }}">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
            </tr>
            <tr>
                <td>Recuento de Plaquetas</td>
                <td class="codigo">85595</td>
                <td class="{{ in_array('85595', $laboratory_studies) ? 'marcado' : '' }}">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                <td>Curva de Insulina</td>
                <td class="codigo">83525</td>
                <td class="{{ in_array('83525', $laboratory_studies) ? 'marcado' : '' }}">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                <td>Herpes Simple IGG</td>
                <td class="codigo">86694</td>
                <td class="{{ in_array('86694', $laboratory_studies) ? 'marcado' : '' }}">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
            </tr>
            <tr>
                <td>Recuento de Reticulocitos</td>
                <td class="codigo">85044</td>
                <td class="{{ in_array('85044', $laboratory_studies) ? 'marcado' : '' }}">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                <td><b>HORMONAS</b></td>
                <td class="codigo"></td>
                <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                <td>Herpes Simple IGM</td>
                <td class="codigo">86695</td>
                <td class="{{ in_array('86695', $laboratory_studies) ? 'marcado' : '' }}">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
            </tr>
            <tr>
                <td>Eritrosedimentación</td>
                <td class="codigo">85651</td>
                <td class="{{ in_array('85651', $laboratory_studies) ? 'marcado' : '' }}">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                <td>Cortisol am/pm</td>
                <td class="codigo">82529</td>
                <td class="{{ in_array('82529', $laboratory_studies) ? 'marcado' : '' }}">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                <td>Helictobacter Pylori</td>
                <td class="codigo">86677</td>
                <td class="{{ in_array('86677', $laboratory_studies) ? 'marcado' : '' }}">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
            </tr>
            <tr>
                <td>Frote Periférico, (Todos)</td>
                <td class="codigo">85060</td>
                <td class="{{ in_array('85060', $laboratory_studies) ? 'marcado' : '' }}">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                <td>FSH</td>
                <td class="codigo">83001</td>
                <td class="{{ in_array('83001', $laboratory_studies) ? 'marcado' : '' }}">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                <td>HIV</td>
                <td class="codigo">86701</td>
                <td class="{{ in_array('86701', $laboratory_studies) ? 'marcado' : '' }}">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
            </tr>
            <tr>
                <td>Grupo RH</td>
                <td class="codigo">86900</td>
                <td class="{{ in_array('86900', $laboratory_studies) ? 'marcado' : '' }}">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                <td>Insulina</td>
                <td class="codigo">83525</td>
                <td class="{{ in_array('83525', $laboratory_studies) ? 'marcado' : '' }}">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                <td>INMUNOLOGIA IGG-IGM-IGA</td>
                <td class="codigo">82784</td>
                <td class="{{ in_array('82784', $laboratory_studies) ? 'marcado' : '' }}">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
            </tr>
            <tr>
                <td>Coombs Directo</td>
                <td class="codigo">86880</td>
                <td class="{{ in_array('86880', $laboratory_studies) ? 'marcado' : '' }}">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                <td>LH</td>
                <td class="codigo">83002</td>
                <td class="{{ in_array('83002', $laboratory_studies) ? 'marcado' : '' }}">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                <td>INMUNOLOGIA IGE</td>
                <td class="codigo">82785</td>
                <td class="{{ in_array('82785', $laboratory_studies) ? 'marcado' : '' }}">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
            </tr>
            <tr>
                <td>Coombs Indirecto</td>
                <td class="codigo">86886</td>
                <td class="{{ in_array('86886', $laboratory_studies) ? 'marcado' : '' }}">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                <td>Prolactina</td>
                <td class="codigo">84146</td>
                <td class="{{ in_array('84146', $laboratory_studies) ? 'marcado' : '' }}">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                <td>Huddleson</td>
                <td class="codigo">86622</td>
                <td class="{{ in_array('86622', $laboratory_studies) ? 'marcado' : '' }}">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
            </tr>
            <tr>
                <td><b>COAGULACION</b></td>
                <td class="codigo"></td>
                <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                <td>Progesterona</td>
                <td class="codigo">84144</td>
                <td class="{{ in_array('84144', $laboratory_studies) ? 'marcado' : '' }}">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                <td>Mono Test</td>
                <td class="codigo">86308</td>
                <td class="{{ in_array('86308', $laboratory_studies) ? 'marcado' : '' }}">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
            </tr>
            <tr>
                <td>Fibrígeno</td>
                <td class="codigo">85384</td>
                <td class="{{ in_array('85384', $laboratory_studies) ? 'marcado' : '' }}">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                <td>T3</td>
                <td class="codigo">84480</td>
                <td class="{{ in_array('84480', $laboratory_studies) ? 'marcado' : '' }}">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                <td>Torch IGG</td>
                <td class="codigo">800901</td>
                <td class="{{ in_array('800901', $laboratory_studies) ? 'marcado' : '' }}">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
            </tr>
            <tr>
                <td>Crioglobulina</td>
                <td class="codigo">82596</td>
                <td class="{{ in_array('82596', $laboratory_studies) ? 'marcado' : '' }}">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                <td>T4</td>
                <td class="codigo">84439</td>
                <td class="{{ in_array('84439', $laboratory_studies) ? 'marcado' : '' }}">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                <td>Torch IGM</td>
                <td class="codigo">800903</td>
                <td class="{{ in_array('800903', $laboratory_studies) ? 'marcado' : '' }}">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
            </tr>
            <tr>
                <td>Tiempo Parcial Tromboplastina T.P.T.</td>
                <td class="codigo">85730</td>
                <td class="{{ in_array('85730', $laboratory_studies) ? 'marcado' : '' }}">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                <td>TSH</td>
                <td class="codigo">84443</td>
                <td class="{{ in_array('84443', $laboratory_studies) ? 'marcado' : '' }}">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                <td>Toxoplasma IGG</td>
                <td class="codigo">86777</td>
                <td class="{{ in_array('86777', $laboratory_studies) ? 'marcado' : '' }}">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
            </tr>
            <tr>
                <td>Tiempo de Protombina T.P.</td>
                <td class="codigo">85610</td>
                <td class="{{ in_array('85610', $laboratory_studies) ? 'marcado' : '' }}">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                <td>Fosfatasa Acida Prostática</td>
                <td class="codigo">84066</td>
                <td class="{{ in_array('84066', $laboratory_studies) ? 'marcado' : '' }}">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                <td>Toxoplasma IGM</td>
                <td class="codigo">86778</td>
                <td class="{{ in_array('86778', $laboratory_studies) ? 'marcado' : '' }}">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
            </tr>
            <tr>
                <td>Tiempo de Sangría</td>
                <td class="codigo">85002</td>
                <td class="{{ in_array('85002', $laboratory_studies) ? 'marcado' : '' }}">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                <td>Estradiol</td>
                <td class="codigo">82670</td>
                <td class="{{ in_array('82670', $laboratory_studies) ? 'marcado' : '' }}">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                <td>Anticuerpo Cardiolipina</td>
                <td class="codigo">861472</td>
                <td class="{{ in_array('861472', $laboratory_studies) ? 'marcado' : '' }}">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
            </tr>
            <tr>
                <td><b>UROLOGIA</b></td>
                <td class="codigo"></td>
                <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                <td>ACTH</td>
                <td class="codigo">82024</td>
                <td class="{{ in_array('82024', $laboratory_studies) ? 'marcado' : '' }}">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                <td>Dengue IGG / IGM</td>
                <td class="codigo">867901</td>
                <td class="{{ in_array('867901', $laboratory_studies) ? 'marcado' : '' }}">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
            </tr>
            <tr>
                <td>Orina Completa</td>
                <td class="codigo">81000</td>
                <td class="{{ in_array('81000', $laboratory_studies) ? 'marcado' : '' }}">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                <td>Gastrina</td>
                <td class="codigo">82941</td>
                <td class="{{ in_array('82941', $laboratory_studies) ? 'marcado' : '' }}">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                <td>Anticuerpo Mycoplasma</td>
                <td class="codigo">86738</td>
                <td class="{{ in_array('86738', $laboratory_studies) ? 'marcado' : '' }}">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
            </tr>
            <tr>
                <td>Calcio Orina</td>
                <td class="codigo">82340</td>
                <td class="{{ in_array('82340', $laboratory_studies) ? 'marcado' : '' }}">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                <td>Testosterona</td>
                <td class="codigo">84403</td>
                <td class="{{ in_array('84403', $laboratory_studies) ? 'marcado' : '' }}">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                <td><b>MICROBIOLOGIA</b></td>
                <td class="codigo"></td>
                <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
            </tr>
            <tr>
                <td>Albumina</td>
                <td class="codigo">820421</td>
                <td class="{{ in_array('820421', $laboratory_studies) ? 'marcado' : '' }}">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                <td><b>SEROLOGIA</b></td>
                <td class="codigo"></td>
                <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                <td>Frote/Cultivo Abceso</td>
                <td class="codigo">870722</td>
                <td class="{{ in_array('870722', $laboratory_studies) ? 'marcado' : '' }}">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
            </tr>
            <tr>
                <td><b>COPROLOGIA</b></td>
                <td class="codigo"></td>
                <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                <td>Anti DNA</td>
                <td class="codigo">86225</td>
                <td class="{{ in_array('86225', $laboratory_studies) ? 'marcado' : '' }}">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                <td>F/C Cualquier Región</td>
                <td class="codigo">8707013</td>
                <td class="{{ in_array('8707013', $laboratory_studies) ? 'marcado' : '' }}">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
            </tr>
            <tr>
                <td>Heces Completa</td>
                <td class="codigo">87015</td>
                <td class="{{ in_array('87015', $laboratory_studies) ? 'marcado' : '' }}">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                <td>Antiestreptolisinas</td>
                <td class="codigo">86060</td>
                <td class="{{ in_array('86060', $laboratory_studies) ? 'marcado' : '' }}">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                <td>F/C Esputo Corriente</td>
                <td class="codigo">89359</td>
                <td class="{{ in_array('89359', $laboratory_studies) ? 'marcado' : '' }}">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
            </tr>
            <tr>
                <td>Enema Salino</td>
                <td class="codigo">87177</td>
                <td class="{{ in_array('87177', $laboratory_studies) ? 'marcado' : '' }}">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                <td>Complemento (C3-C4)</td>
                <td class="codigo">86160</td>
                <td class="{{ in_array('86160', $laboratory_studies) ? 'marcado' : '' }}">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                <td>F/C Garganta-Nariz</td>
                <td class="codigo">87060</td>
                <td class="{{ in_array('87060', $laboratory_studies) ? 'marcado' : '' }}">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
            </tr>
            <tr>
                <td>P.V.A.</td>
                <td class="codigo">88313</td>
                <td class="{{ in_array('88313', $laboratory_studies) ? 'marcado' : '' }}">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                <td>Factor Antinucleico</td>
                <td class="codigo">86038</td>
                <td class="{{ in_array('88313', $laboratory_studies) ? 'marcado' : '' }}">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                <td>F/C Heces Directo</td>
                <td class="codigo">87045</td>
                <td class="{{ in_array('88313', $laboratory_studies) ? 'marcado' : '' }}">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
            </tr>
            <tr>
                <td>Sangre Oculta (Guayaco)</td>
                <td class="codigo">82270</td>
                <td class="{{ in_array('82270', $laboratory_studies) ? 'marcado' : '' }}">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                <td>Anticuerpos Tiroglubina</td>
                <td class="codigo">84432</td>
                <td class="{{ in_array('84432', $laboratory_studies) ? 'marcado' : '' }}">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                <td>F/C Ziel Neelsen</td>
                <td class="codigo">87206</td>
                <td class="{{ in_array('87206', $laboratory_studies) ? 'marcado' : '' }}">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
            </tr>
            <tr>
                <td>Rotavirus</td>
                <td class="codigo">86759</td>
                <td class="{{ in_array('86759', $laboratory_studies) ? 'marcado' : '' }}">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                <td>Anticuerpos Microsomales</td>
                <td class="codigo">86376</td>
                <td class="{{ in_array('86376', $laboratory_studies) ? 'marcado' : '' }}">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                <td>F/C Orina</td>
                <td class="codigo">87086</td>
                <td class="{{ in_array('87086', $laboratory_studies) ? 'marcado' : '' }}">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
            </tr>
            <tr>
                <td>Antigeno de Giardia</td>
                <td class="codigo">86674</td>
                <td class="{{ in_array('86674', $laboratory_studies) ? 'marcado' : '' }}">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                <td>Latex Globulina o fact. Reumatoideo</td>
                <td class="codigo">86431</td>
                <td class="{{ in_array('86431', $laboratory_studies) ? 'marcado' : '' }}">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                <td>F/C Sangre</td>
                <td class="codigo">87040</td>
                <td class="{{ in_array('87040', $laboratory_studies) ? 'marcado' : '' }}">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
            </tr>
            <tr>
                <td>Antigeno Amebiano</td>
                <td class="codigo">86641</td>
                <td class="{{ in_array('86641', $laboratory_studies) ? 'marcado' : '' }}">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                <td>RPR / V DRL cardiolipina</td>
                <td class="codigo">86593</td>
                <td class="{{ in_array('86593', $laboratory_studies) ? 'marcado' : '' }}">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                <td>KOH / Cultivo Hongos</td>
                <td class="codigo">87102</td>
                <td class="{{ in_array('87102', $laboratory_studies) ? 'marcado' : '' }}">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
            </tr>
            <tr>
                <td>Helictobacter Pylori en Heces</td>
                <td class="codigo">866771</td>
                <td class="{{ in_array('866771', $laboratory_studies) ? 'marcado' : '' }}">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                <td>HCG Cualitativa</td>
                <td class="codigo">84702</td>
                <td class="{{ in_array('84702', $laboratory_studies) ? 'marcado' : '' }}">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                <td>Clostridium Dific</td>
                <td class="codigo">87230</td>
                <td class="{{ in_array('87230', $laboratory_studies) ? 'marcado' : '' }}">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
            </tr>
            <tr>
                <td><b>ELECTROLITOS</b></td>
                <td class="codigo"></td>
                <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                <td>HCG Cuantitativa</td>
                <td class="codigo">847021</td>
                <td class="{{ in_array('847021', $laboratory_studies) ? 'marcado' : '' }}">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                <td>F/C Ojo</td>
                <td class="codigo">87072</td>
                <td class="{{ in_array('87072', $laboratory_studies) ? 'marcado' : '' }}">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
            </tr>
            <tr>
                <td>Calcio</td>
                <td class="codigo">82310</td>
                <td  class="{{ in_array('82310', $laboratory_studies) ? 'marcado' : '' }}">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                <td>Widal</td>
                <td class="codigo">86768</td>
                <td  class="{{ in_array('86768', $laboratory_studies) ? 'marcado' : '' }}">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                <td>Frote Gram</td>
                <td class="codigo">87205</td>
                <td  class="{{ in_array('87205', $laboratory_studies) ? 'marcado' : '' }}">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
            </tr>
            <tr>
                <td>Cloruros</td>
                <td class="codigo">82435</td>
                <td class="{{ in_array('82435', $laboratory_studies) ? 'marcado' : '' }}">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                <td>Proteína C Reactiva</td>
                <td class="codigo">86140</td>
                <td class="{{ in_array('86140', $laboratory_studies) ? 'marcado' : '' }}">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                <td>Frote Hongos</td>
                <td class="codigo">871021</td>
                <td class="{{ in_array('871021', $laboratory_studies) ? 'marcado' : '' }}">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
            </tr>
            <tr>
                <td>Fósforo</td>
                <td class="codigo">84100</td>
                <td class="{{ in_array('84100', $laboratory_studies) ? 'marcado' : '' }}">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                <td>Anti-Transglutaminasa</td>
                <td class="codigo">866252</td>
                <td  class="{{ in_array('866252', $laboratory_studies) ? 'marcado' : '' }}">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                <td><b>VARIOS</b></td>
                <td class="codigo"></td>
                <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
            </tr>
            <tr>
                <td>Litio</td>
                <td class="codigo">80178</td>
                <td class="{{ in_array('80178', $laboratory_studies) ? 'marcado' : '' }}">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                <td>Anti-Gliadina</td>
                <td class="codigo">866251</td>
                <td class="{{ in_array('866251', $laboratory_studies) ? 'marcado' : '' }}">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                <td>Absorción Xilosa</td>
                <td class="codigo">84620</td>
                <td class="{{ in_array('84620', $laboratory_studies) ? 'marcado' : '' }}">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
            </tr>
            <tr>
                <td>Magnesio</td>
                <td class="codigo">83735</td>
                <td  class="{{ in_array('83735', $laboratory_studies) ? 'marcado' : '' }}">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                <td><b>MARCADORES TUMORALES</b></td>
                <td class="codigo"></td>
                <td >&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                <td>Acido Vanil Mándelico</td>
                <td class="codigo">84585</td>
                <td  class="{{ in_array('84585', $laboratory_studies) ? 'marcado' : '' }}">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
            </tr>
            <tr>
                <td>Potasio</td>
                <td class="codigo">84132</td>
                <td  class="{{ in_array('84132', $laboratory_studies) ? 'marcado' : '' }}">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                <td>Antigeno Prostático Específico PSA</td>
                <td class="codigo">84153</td>
                <td  class="{{ in_array('84153', $laboratory_studies) ? 'marcado' : '' }}">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                <td>Campo Oscuro</td>
                <td class="codigo">87164</td>
                <td  class="{{ in_array('87164', $laboratory_studies) ? 'marcado' : '' }}">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
            </tr>
            <tr>
                <td>Potasio en Orina</td>
                <td class="codigo">84133</td>
                <td class="{{ in_array('84133', $laboratory_studies) ? 'marcado' : '' }}">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                <td>Alfa Feto Proteínas EFP</td>
                <td class="codigo">82105</td>
                <td class="{{ in_array('82105', $laboratory_studies) ? 'marcado' : '' }}">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                <td>Cálculo Urinario</td>
                <td class="codigo">82360</td>
                <td class="{{ in_array('82360', $laboratory_studies) ? 'marcado' : '' }}">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
            </tr>
            <tr>
                <td>Sodio</td>
                <td class="codigo">84295</td>
                <td  class="{{ in_array('84295', $laboratory_studies) ? 'marcado' : '' }}">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                <td>Antigeno Carcinoembronario CEA</td>
                <td class="codigo">82378</td>
                <td  class="{{ in_array('82378', $laboratory_studies) ? 'marcado' : '' }}">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                <td>Cap. de Saturación de Hierro</td>
                <td class="codigo">83550</td>
                <td  class="{{ in_array('83550', $laboratory_studies) ? 'marcado' : '' }}">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
            </tr>
            <tr>
                <td><b>ENZIMAS</b></td>
                <td class="codigo"></td>
                <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                <td>CA-125</td>
                <td class="codigo">86316</td>
                <td class="{{ in_array('86316', $laboratory_studies) ? 'marcado' : '' }}">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                <td>Hierro</td>
                <td class="codigo">85340</td>
                <td class="{{ in_array('85340', $laboratory_studies) ? 'marcado' : '' }}">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
            </tr>
            <tr>
                <td>Aldolasa</td>
                <td class="codigo">82085</td>
                <td class="{{ in_array('82085', $laboratory_studies) ? 'marcado' : '' }}">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                <td>CA-15-3</td>
                <td class="codigo">863161</td>
                <td class="{{ in_array('863161', $laboratory_studies) ? 'marcado' : '' }}">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                <td>Sudor (NA, K, CL)</td>
                <td class="codigo">89360</td>
                <td class="{{ in_array('89360', $laboratory_studies) ? 'marcado' : '' }}">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
            </tr>
            <tr>
                <td>Amilasa</td>
                <td class="codigo">82150</td>
                <td class="{{ in_array('82150', $laboratory_studies) ? 'marcado' : '' }}">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                <td>CA-19-9</td>
                <td class="codigo">863162</td>
                <td class="{{ in_array('863162', $laboratory_studies) ? 'marcado' : '' }}">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                <td>PANEL ALERGENOS</td>
                <td class="codigo">95004</td>
                <td class="{{ in_array('95004', $laboratory_studies) ? 'marcado' : '' }}">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
            </tr>
            <tr>
                <td>Creatin Kinasa Fracción CK-MB</td>
                <td class="codigo">82553</td>
                <td  class="{{ in_array('82553', $laboratory_studies) ? 'marcado' : '' }}">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                <td>Antigeno Prostático Libre</td>
                <td class="codigo">841531</td>
                <td  class="{{ in_array('841531', $laboratory_studies) ? 'marcado' : '' }}">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                <td>PANEL ALIMENTICIOS</td>
                <td class="codigo">950042</td>
                <td  class="{{ in_array('950042', $laboratory_studies) ? 'marcado' : '' }}">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
            </tr>
            <tr>
                <td>Colinesterasa</td>
                <td class="codigo">82480</td>
                <td class="{{ in_array('82480', $laboratory_studies) ? 'marcado' : '' }}">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                <td><b>HEPATICA</b></td>
                <td class="codigo"></td>
                <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                <td><b>OTROS</b></td>
                <td class="codigo"></td>
                <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
            </tr>
            <tr>
                <td>TGO</td>
                <td class="codigo">84450</td>
                <td class="{{ in_array('84450', $laboratory_studies) ? 'marcado' : '' }}">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                <td>Amonio</td>
                <td class="codigo">82140</td>
                <td class="{{ in_array('82140', $laboratory_studies) ? 'marcado' : '' }}">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                <td></td>
                <td class="codigo"></td>
                <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
            </tr>
            <tr>
                <td>TGP</td>
                <td class="codigo">84460</td>
                <td class="{{ in_array('84460', $laboratory_studies) ? 'marcado' : '' }}">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                <td>Bilirrubina Directa</td>
                <td class="codigo">82255</td>
                <td class="{{ in_array('82255', $laboratory_studies) ? 'marcado' : '' }}">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                <td></td>
                <td class="codigo"></td>
                <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
            </tr>
            <tr>
                <td>Lipasa</td>
                <td class="codigo">83690</td>
                <td class="{{ in_array('83690', $laboratory_studies) ? 'marcado' : '' }}">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                <td>Bilirrubina Total</td>
                <td class="codigo">82250</td>
                <td class="{{ in_array('82250', $laboratory_studies) ? 'marcado' : '' }}">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                <td></td>
                <td class="codigo"></td>
                <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
            </tr>
            <tr>
                <td>Gamma Glutamil</td>
                <td class="codigo">82977</td>
                <td class="{{ in_array('82977', $laboratory_studies) ? 'marcado' : '' }}">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                <td>Proteínas Totales</td>
                <td class="codigo">84155</td>
                <td class="{{ in_array('84155', $laboratory_studies) ? 'marcado' : '' }}">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                <td></td>
                <td class="codigo"></td>
                <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
            </tr>
            <tr>
                <td>Fosfatasa Alcalina</td>
                <td class="codigo">84075</td>
                <td class="{{ in_array('84075', $laboratory_studies) ? 'marcado' : '' }}">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                <td>Albumia</td>
                <td class="codigo">82040</td>
                <td class="{{ in_array('82040', $laboratory_studies) ? 'marcado' : '' }}">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                <td></td>
                <td class="codigo"></td>
                <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
            </tr>
            <tr>
                <td>Fosfatasa Acida</td>
                <td class="codigo">84060</td>
                <td  class="{{ in_array('84060', $laboratory_studies) ? 'marcado' : '' }}">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                <td><b>DROGAS</b></td>
                <td class="codigo"></td>
                <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                <td></td>
                <td class="codigo"></td>
                <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
            </tr>
            <tr>
                <td><b>LIPIDOS</b></td>
                <td class="codigo"></td>
                <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                <td>Acido Valproico</td>
                <td class="codigo">80164</td>
                <td class="{{ in_array('80164', $laboratory_studies) ? 'marcado' : '' }}">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                <td></td>
                <td class="codigo"></td>
                <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
            </tr>
            <tr>
                <td>Colesterol</td>
                <td class="codigo">82465</td>
                <td class="{{ in_array('82465', $laboratory_studies) ? 'marcado' : '' }}">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                <td>Carbamazepina</td>
                <td class="codigo">80156</td>
                <td class="{{ in_array('80156', $laboratory_studies) ? 'marcado' : '' }}">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                <td></td>
                <td class="codigo"></td>
                <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
            </tr>
            <tr>
                <td>HDL-Chol</td>
                <td class="codigo">83718</td>
                <td class="{{ in_array('83718', $laboratory_studies) ? 'marcado' : '' }}">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                <td>Fenitoina</td>
                <td class="codigo">80185</td>
                <td class="{{ in_array('80185', $laboratory_studies) ? 'marcado' : '' }}">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                <td></td>
                <td class="codigo"></td>
                <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
            </tr>
            <tr>
                <td>LDL-Chol</td>
                <td class="codigo">83721</td>
                <td  class="{{ in_array('83721', $laboratory_studies) ? 'marcado' : '' }}">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                <td>Fenobarbital</td>
                <td class="codigo">80184</td>
                <td   class="{{ in_array('80184', $laboratory_studies) ? 'marcado' : '' }}">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                <td></td>
                <td class="codigo"></td>
                <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
            </tr>
            <tr>
                <td>VLDL CHOL</td>
                <td class="codigo">83719</td>
                <td  class="{{ in_array('83719', $laboratory_studies) ? 'marcado' : '' }}">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                <td>Teofililna</td>
                <td class="codigo">80198</td>
                <td  class="{{ in_array('80198', $laboratory_studies) ? 'marcado' : '' }}">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                <td></td>
                <td class="codigo"></td>
                <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
            </tr>
            <tr>
                <td>Triglicéridos</td>
                <td class="codigo">84478</td>
                <td  class="{{ in_array('84478', $laboratory_studies) ? 'marcado' : '' }}">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                <td></td>
                <td class="codigo"></td>
                <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                <td></td>
                <td class="codigo"></td>
                <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
            </tr>
        </table>
    </div>
    <style>
        .form-container {
            border: 1px solid #000;
            padding-top: 5px;
            background-color: #f9f9f9;
            gap: 10px;
        }

        .form-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 5px;
        }

        .form-row-label {
            flex: 1;
            display: inline-block;
            gap: 30px;
            align-items: center;
            margin: 2px 0px;
        }

        .important-section {
            border: 1px solid #004D73;
            background-color: #dbe5eb;
        }

        .important-title {
            font-weight: bold;
            color: #004D73;
        }

        .important-text {
            color: #004D73;
        }

        .footer-banner {
            background-color: #004D73;
            color: white;
            text-align: center;
            font-weight: bold;
            margin-top: 0px;
        }

        .document-footer {
            display: flex;
            justify-content: space-between;
            margin-top: 0px;
        }

        .document-code,
        .print-date {
            font-size: 10px;
            color: #000;
        }

        .mb-3 {
            margin-bottom: 8px;
        }

        .mt-5 {
            margin-top: 6px;
        }
    </style>
    <div class="form-container">
        <div class="form-row mb-3 mt-5">
            <div class="form-row-label" style="margin-bottom:3px">
                NÚMERO DE PRUEBAS ORDENADAS<div class="text-line">1</div>NOMBRE DEL MÉDICO SOLICITANTE <div class="text-line">{{$professional['name']}} {{$professional['last_name']}}  </div>
            </div>
        </div>

        <div class="form-row mt-5">
            <div class="form-row-label">
            DOCUMENTO <div class="text-line">{{$professional['document']}}</div> CORREO ELECTRONICO <div class="text-line">         </div>
                FIRMA Y SELLO <div class="text-line"></div> FECHA DE IMPRESION 16/02/2018
            </div>
        </div>

        <div class="important-section">
            <div class="important-title">IMPORTANTE:</div>
            <div class="important-text">TODO EXAMEN DE LABORATORIO DEBE SER REALIZADO POR UN PROVEEDOR AFILIADO A
                ROBLERED</div>
            <div class="important-text">INDICAR AL PACIENTE SI NECESITA ALGUNA PREPARACIÓN PREVIA A LA REALIZACIÓN DE
                ALGÚN EXAMEN ESPECIAL</div>
            <div class="important-text">ÚNICAMENTE MÉDICOS AFILIADOS A ROBLERED PODRÁN SOLICITAR EXÁMENES DE LABORATORIO
            </div>
        </div>

        <div class="footer-banner">
            ESTA ORDEN TIENE VALIDEZ 30 DÍAS CALENDARIO A PARTIR DE SU EMISIÓN
        </div>
    </div>
</body>

</html>
