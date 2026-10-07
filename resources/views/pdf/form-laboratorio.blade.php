<!DOCTYPE html>
<html lang="es">

<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta charset="UTF-8">
    <style>
        /* Estilos generales */
        body,
        html {
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;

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
            background-color: #FF6634;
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
        }

        .field-label {
            color: #FF6634;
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

        .important-title {
            font-weight: bold;
            color: #FF6634;
            font-size: 5.5pt;
        }

        .important-text {
            color: #FF6634;
            font-weight: bold;
            margin: 2px 0;
            font-size: 4pt;
        }

        .footer-banner {
            background-color: #FF6634;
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
            color: #FF6634;
            font-size: 7pt;
            font-weight: bold;
        }

        .print-date {
            color: #FF6634;
            text-align: right;
            font-size: 4pt;
            align-self: center;
        }

        .vertical-text {
            writing-mode: vertical-rl;
            transform: rotate(180deg);
            text-align: center;
            color: #FF6634;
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
            color: #FF6634;
            font-weight: bold;
            font-size: 12px;
        }

        .field-line {
            flex-grow: 1;
            border-bottom: 1px solid #FF6634;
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
            color: #FF6634;
            font-weight: bold;
            font-size: 12px;
            margin-right: 10px;
        }

        .carnet-boxes {
            display: flex;
            margin-right: 0px;
        }

        .dpi-label {
            color: #FF6634;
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
            border: 1px solid #FF6634;
            margin-right: 2px;
        }

        .sin-guiones {
            font-size: 10px;
            color: #000;
            text-align: center;
            margin-top: 2px;
        }

        /* Estilos para impresión */
        @media print {
            body {
                width: 21cm;
                height: 29.7cm;
            }

            .page {
                margin: 0;
                border: none;
                width: 100%;
                height: 100%;
            }
        }
    </style>
</head>

<body>
    <div class="form-row">
        <span class="label">CORREO ELECTRONICO:</span>
        <div class="field-line"></div>
        <span class="label">No. CELULAR:</span>
        <div class="field-line"></div>
    </div>

    <!-- Nombre del Asegurado -->
    <div class="form-row">
        <span class="label">NOMBRE DEL ASEGURADO TITULAR</span>
        <div class="field-line"></div>
    </div>

    <!-- Campos para el nombre -->

    <!-- Nombre completo del paciente -->
    <div class="form-row">
        <span class="label">NOMBRE COMPLETO DEL PACIENTE</span>
        <div class="field-line"></div>
    </div>

    <!-- Campos para el nombre del paciente -->


    <!-- Edad y Empresa -->
    <div class="form-row">
        <span class="label">EDAD</span>
        <div class="field-line"></div>
        <span class="label">EMPRESA / PLAN</span>
        <div class="field-line"></div>
    </div>

    <!-- Carné y DPI -->
    <div class="carnet-container">
        <span class="carnet-label">CARNÉ</span>
        <div class="carnet-boxes">
            <div class="box"></div>
            <div class="box"></div>
            <div class="box"></div>
            <div class="box"></div>
            <div class="box"></div>
            <div class="box"></div>
            <div class="box"></div>
            <div class="box"></div>
            <div class="box"></div>
            <div class="box"></div>
            <div class="box"></div>
            <div class="box"></div>
        </div>

        <span class="dpi-label">DPI:</span>
        <div class="dpi-boxes">
            <div class="box"></div>
            <div class="box"></div>
            <div class="box"></div>
            <div class="box"></div>
            <div class="box"></div>
            <div class="box"></div>
            <div class="box"></div>
            <div class="box"></div>
            <div class="box"></div>
            <div class="box"></div>
            <div class="box"></div>
            <div class="box"></div>
            <div class="box"></div>
        </div>
    </div>

    <!-- (sin guiones) -->
    <div class="sin-guiones">(sin guiones)</div>
    <div class="form-section">
        <div class="section-header">SECCION B. Información que debe ser completada por el Médico Tratante</div>
        <div class="form-content">
            <div class="field-label">1. FECHA DE EMISION DE SOLICITUD FECHA ESTIMADA INICIO ENFERMEDAD</div>
            <div class="text-line" style="width: 100%"></div>

            <div class="field-label">2. DIAGNÓSTICOS</div>
            <div class="diagnosticos">
                <span>1)</span>
                <div class="diagnostico-line"></div>
                <span>2)</span>
                <div class="diagnostico-line"></div>
            </div>
            <div class="diagnosticos">
                <span>3)</span>
                <div class="diagnostico-line"></div>
                <span>4)</span>
                <div class="diagnostico-line"></div>
            </div>
        </div>
    </div>

    <h4>ESTOS EXAMENES NO REQUIEREN PRE-AUTORIZACION</h4>

    <div class="form-section">
        <div class="section-header">SOLO PUEDE ORDENAR PRUEBAS RELACIONADOS CON LOS DIAGNÓSTICOS INDICADOS</div>
        <table>
            <tr>
                <td>PRUEBA HEMATOLOGIA</td>
                <td class="codigo">CÓDIGO</td>
                <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                <td>RENAL</td>
                <td class="codigo">CÓDIGO</td>
                <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                <td>ENFERMEDADES INFECCIOSAS</td>
                <td class="codigo">CÓDIGO</td>
                <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
            </tr>
            <tr>
                <td>Hematología Completa</td>
                <td class="codigo">85031</td>
                <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                <td>Acido Urico</td>
                <td class="codigo">84555</td>
                <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                <td>Digoxina</td>
                <td class="codigo">80162</td>
                <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
            </tr>
            <tr>
                <td>Clasificación de Anemia</td>
                <td class="codigo">85021</td>
                <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                <td>Nitrógeno de Urea</td>
                <td class="codigo">84520</td>
                <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                <td>Anticuerpo Amebas (HIA)</td>
                <td class="codigo">86753</td>
                <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
            </tr>
            <tr>
                <td>Form. Leucocitaria</td>
                <td class="codigo">85009</td>
                <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                <td>Creatinina</td>
                <td class="codigo">82565</td>
                <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                <td>Anticuerpo Rubeola IGG</td>
                <td class="codigo">86762</td>
                <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
            </tr>
            <tr>
                <td>Glóbulos Blancos</td>
                <td class="codigo">85048</td>
                <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                <td><b>PANCREATICA</b></td>
                <td class="codigo"></td>
                <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                <td>Anticuerpo Rubeola IGM</td>
                <td class="codigo">867651</td>
                <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
            </tr>
            <tr>
                <td>Glóbulos Rojos</td>
                <td class="codigo">85041</td>
                <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                <td>Glucosa Ayunas</td>
                <td class="codigo">82947</td>
                <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                <td>Citomegalovirus IGG</td>
                <td class="codigo">86644</td>
                <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
            </tr>
            <tr>
                <td>Gota Gruesa</td>
                <td class="codigo">87207</td>
                <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                <td>Glucosa 2 HPP</td>
                <td class="codigo">82950</td>
                <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                <td>Citomegalovirus IGM</td>
                <td class="codigo">86645</td>
                <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
            </tr>
            <tr>
                <td>Hematocrito</td>
                <td class="codigo">85014</td>
                <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                <td>Hemoglobina Glicosilada</td>
                <td class="codigo">83036</td>
                <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                <td>FTA-abs</td>
                <td class="codigo">86781</td>
                <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
            </tr>
            <tr>
                <td>Hemoglobina</td>
                <td class="codigo">85018</td>
                <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                <td>Curva Tolerancia Glucosa 3 horas</td>
                <td class="codigo">82951</td>
                <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                <td>Hepatitis B Antigeno</td>
                <td class="codigo">86287</td>
                <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
            </tr>
            <tr>
                <td>Recuento de Eosinofilos</td>
                <td class="codigo">85012</td>
                <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                <td>Curva Tolerancia Glucosa 5 horas</td>
                <td class="codigo">829511</td>
                <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                <td>Hepatitis B Anticuerpo</td>
                <td class="codigo">86291</td>
                <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
            </tr>
            <tr>
                <td>Recuento de Plaquetas</td>
                <td class="codigo">85595</td>
                <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                <td>Curva de Insulina</td>
                <td class="codigo">83525</td>
                <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                <td>Herpes Simple IGG</td>
                <td class="codigo">86694</td>
                <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
            </tr>
            <tr>
                <td>Recuento de Reticulocitos</td>
                <td class="codigo">85044</td>
                <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                <td><b>HORMONAS</b></td>
                <td class="codigo"></td>
                <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                <td>Herpes Simple IGM</td>
                <td class="codigo">86695</td>
                <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
            </tr>
            <tr>
                <td>Eritrosedimentación</td>
                <td class="codigo">85651</td>
                <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                <td>Cortisol am/pm</td>
                <td class="codigo">82529</td>
                <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                <td>Helictobacter Pylori</td>
                <td class="codigo">86677</td>
                <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
            </tr>
            <tr>
                <td>Frote Periférico, (Todos)</td>
                <td class="codigo">85060</td>
                <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                <td>FSH</td>
                <td class="codigo">83001</td>
                <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                <td>HIV</td>
                <td class="codigo">86701</td>
                <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
            </tr>
            <tr>
                <td>Grupo RH</td>
                <td class="codigo">86900</td>
                <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                <td>Insulina</td>
                <td class="codigo">83525</td>
                <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                <td>INMUNOLOGIA IGG-IGM-IGA</td>
                <td class="codigo">82784</td>
                <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
            </tr>
            <tr>
                <td>Coombs Directo</td>
                <td class="codigo">86880</td>
                <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                <td>LH</td>
                <td class="codigo">83002</td>
                <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                <td>INMUNOLOGIA IGE</td>
                <td class="codigo">82785</td>
                <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
            </tr>
            <tr>
                <td>Coombs Indirecto</td>
                <td class="codigo">86886</td>
                <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                <td>Prolactina</td>
                <td class="codigo">84146</td>
                <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                <td>Huddleson</td>
                <td class="codigo">86622</td>
                <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
            </tr>
            <tr>
                <td><b>COAGULACION</b></td>
                <td class="codigo"></td>
                <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                <td>Progesterona</td>
                <td class="codigo">84144</td>
                <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                <td>Mono Test</td>
                <td class="codigo">86308</td>
                <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
            </tr>
            <tr>
                <td>Fibrígeno</td>
                <td class="codigo">85384</td>
                <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                <td>T3</td>
                <td class="codigo">84480</td>
                <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                <td>Torch IGG</td>
                <td class="codigo">800901</td>
                <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
            </tr>
            <tr>
                <td>Crioglobulina</td>
                <td class="codigo">82596</td>
                <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                <td>T4</td>
                <td class="codigo">84439</td>
                <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                <td>Torch IGM</td>
                <td class="codigo">800903</td>
                <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
            </tr>
            <tr>
                <td>Tiempo Parcial Tromboplastina T.P.T.</td>
                <td class="codigo">85730</td>
                <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                <td>TSH</td>
                <td class="codigo">84443</td>
                <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                <td>Toxoplasma IGG</td>
                <td class="codigo">86777</td>
                <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
            </tr>
            <tr>
                <td>Tiempo de Protombina T.P.</td>
                <td class="codigo">85610</td>
                <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                <td>Fosfatasa Acida Prostática</td>
                <td class="codigo">84066</td>
                <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                <td>Toxoplasma IGM</td>
                <td class="codigo">86778</td>
                <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
            </tr>
            <tr>
                <td>Tiempo de Sangría</td>
                <td class="codigo">85002</td>
                <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                <td>Estradiol</td>
                <td class="codigo">82670</td>
                <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                <td>Anticuerpo Cardiolipina</td>
                <td class="codigo">861472</td>
                <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
            </tr>
            <tr>
                <td><b>UROLOGIA</b></td>
                <td class="codigo"></td>
                <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                <td>ACTH</td>
                <td class="codigo">82024</td>
                <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                <td>Dengue IGG / IGM</td>
                <td class="codigo">867901</td>
                <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
            </tr>
            <tr>
                <td>Orina Completa</td>
                <td class="codigo">81000</td>
                <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                <td>Gastrina</td>
                <td class="codigo">82941</td>
                <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                <td>Anticuerpo Mycoplasma</td>
                <td class="codigo">86738</td>
                <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
            </tr>
            <tr>
                <td>Calcio Orina</td>
                <td class="codigo">82340</td>
                <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                <td>Testosterona</td>
                <td class="codigo">84403</td>
                <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                <td><b>MICROBIOLOGIA</b></td>
                <td class="codigo"></td>
                <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
            </tr>
            <tr>
                <td>Albumina</td>
                <td class="codigo">820421</td>
                <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                <td><b>SEROLOGIA</b></td>
                <td class="codigo"></td>
                <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                <td>Frote/Cultivo Abceso</td>
                <td class="codigo">870722</td>
                <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
            </tr>
            <tr>
                <td><b>COPROLOGIA</b></td>
                <td class="codigo"></td>
                <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                <td>Anti DNA</td>
                <td class="codigo">86225</td>
                <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                <td>F/C Cualquier Región</td>
                <td class="codigo">8707013</td>
                <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
            </tr>
            <tr>
                <td>Heces Completa</td>
                <td class="codigo">87015</td>
                <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                <td>Antiestreptolisinas</td>
                <td class="codigo">86060</td>
                <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                <td>F/C Esputo Corriente</td>
                <td class="codigo">89359</td>
                <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
            </tr>
            <tr>
                <td>Enema Salino</td>
                <td class="codigo">87177</td>
                <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                <td>Complemento (C3-C4)</td>
                <td class="codigo">86160</td>
                <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                <td>F/C Garganta-Nariz</td>
                <td class="codigo">87060</td>
                <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
            </tr>
            <tr>
                <td>P.V.A.</td>
                <td class="codigo">88313</td>
                <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                <td>Factor Antinucleico</td>
                <td class="codigo">86038</td>
                <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                <td>F/C Heces Directo</td>
                <td class="codigo">87045</td>
                <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
            </tr>
            <tr>
                <td>Sangre Oculta (Guayaco)</td>
                <td class="codigo">82270</td>
                <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                <td>Anticuerpos Tiroglubina</td>
                <td class="codigo">84432</td>
                <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                <td>F/C Ziel Neelsen</td>
                <td class="codigo">87206</td>
                <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
            </tr>
            <tr>
                <td>Rotavirus</td>
                <td class="codigo">86759</td>
                <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                <td>Anticuerpos Microsomales</td>
                <td class="codigo">86376</td>
                <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                <td>F/C Orina</td>
                <td class="codigo">87086</td>
                <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
            </tr>
            <tr>
                <td>Antigeno de Giardia</td>
                <td class="codigo">86674</td>
                <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                <td>Latex Globulina o fact. Reumatoideo</td>
                <td class="codigo">86431</td>
                <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                <td>F/C Sangre</td>
                <td class="codigo">87040</td>
                <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
            </tr>
            <tr>
                <td>Antigeno Amebiano</td>
                <td class="codigo">86641</td>
                <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                <td>RPR / V DRL cardiolipina</td>
                <td class="codigo">86593</td>
                <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                <td>KOH / Cultivo Hongos</td>
                <td class="codigo">87102</td>
                <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
            </tr>
            <tr>
                <td>Helictobacter Pylori en Heces</td>
                <td class="codigo">866771</td>
                <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                <td>HCG Cualitativa</td>
                <td class="codigo">84702</td>
                <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                <td>Clostridium Dific</td>
                <td class="codigo">87230</td>
                <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
            </tr>
            <tr>
                <td><b>ELECTROLITOS</b></td>
                <td class="codigo"></td>
                <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                <td>HCG Cuantitativa</td>
                <td class="codigo">847021</td>
                <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                <td>F/C Ojo</td>
                <td class="codigo">87072</td>
                <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
            </tr>
            <tr>
                <td>Calcio</td>
                <td class="codigo">82310</td>
                <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                <td>Widal</td>
                <td class="codigo">86768</td>
                <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                <td>Frote Gram</td>
                <td class="codigo">87205</td>
                <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
            </tr>
            <tr>
                <td>Cloruros</td>
                <td class="codigo">82435</td>
                <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                <td>Proteína C Reactiva</td>
                <td class="codigo">86140</td>
                <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                <td>Frote Hongos</td>
                <td class="codigo">871021</td>
                <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
            </tr>
            <tr>
                <td>Fósforo</td>
                <td class="codigo">84100</td>
                <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                <td>Anti-Transglutaminasa</td>
                <td class="codigo">866252</td>
                <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                <td><b>VARIOS</b></td>
                <td class="codigo"></td>
                <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
            </tr>
            <tr>
                <td>Litio</td>
                <td class="codigo">80178</td>
                <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                <td>Anti-Gliadina</td>
                <td class="codigo">866251</td>
                <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                <td>Absorción Xilosa</td>
                <td class="codigo">84620</td>
                <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
            </tr>
            <tr>
                <td>Magnesio</td>
                <td class="codigo">83735</td>
                <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                <td><b>MARCADORES TUMORALES</b></td>
                <td class="codigo"></td>
                <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                <td>Acido Vanil Mándelico</td>
                <td class="codigo">84585</td>
                <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
            </tr>
            <tr>
                <td>Potasio</td>
                <td class="codigo">84132</td>
                <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                <td>Antigeno Prostático Específico PSA</td>
                <td class="codigo">84153</td>
                <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                <td>Campo Oscuro</td>
                <td class="codigo">87164</td>
                <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
            </tr>
            <tr>
                <td>Potasio en Orina</td>
                <td class="codigo">84133</td>
                <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                <td>Alfa Feto Proteínas EFP</td>
                <td class="codigo">82105</td>
                <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                <td>Cálculo Urinario</td>
                <td class="codigo">82360</td>
                <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
            </tr>
            <tr>
                <td>Sodio</td>
                <td class="codigo">84295</td>
                <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                <td>Antigeno Carcinoembronario CEA</td>
                <td class="codigo">82378</td>
                <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                <td>Cap. de Saturación de Hierro</td>
                <td class="codigo">83550</td>
                <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
            </tr>
            <tr>
                <td><b>ENZIMAS</b></td>
                <td class="codigo"></td>
                <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                <td>CA-125</td>
                <td class="codigo">86316</td>
                <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                <td>Hierro</td>
                <td class="codigo">85340</td>
                <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
            </tr>
            <tr>
                <td>Aldolasa</td>
                <td class="codigo">82085</td>
                <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                <td>CA-15-3</td>
                <td class="codigo">863161</td>
                <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                <td>Sudor (NA, K, CL)</td>
                <td class="codigo">89360</td>
                <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
            </tr>
            <tr>
                <td>Amilasa</td>
                <td class="codigo">82150</td>
                <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                <td>CA-19-9</td>
                <td class="codigo">863162</td>
                <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                <td>PANEL ALERGENOS</td>
                <td class="codigo">95004</td>
                <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
            </tr>
            <tr>
                <td>Creatin Kinasa Fracción CK-MB</td>
                <td class="codigo">82553</td>
                <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                <td>Antigeno Prostático Libre</td>
                <td class="codigo">841531</td>
                <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                <td>PANEL ALIMENTICIOS</td>
                <td class="codigo">950042</td>
                <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
            </tr>
            <tr>
                <td>Colinesterasa</td>
                <td class="codigo">82480</td>
                <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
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
                <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                <td>Amonio</td>
                <td class="codigo">82140</td>
                <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                <td></td>
                <td class="codigo"></td>
                <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
            </tr>
            <tr>
                <td>TGP</td>
                <td class="codigo">84460</td>
                <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                <td>Bilirrubina Directa</td>
                <td class="codigo">82255</td>
                <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                <td></td>
                <td class="codigo"></td>
                <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
            </tr>
            <tr>
                <td>Lipasa</td>
                <td class="codigo">83690</td>
                <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                <td>Bilirrubina Total</td>
                <td class="codigo">82250</td>
                <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                <td></td>
                <td class="codigo"></td>
                <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
            </tr>
            <tr>
                <td>Gamma Glutamil</td>
                <td class="codigo">82977</td>
                <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                <td>Proteínas Totales</td>
                <td class="codigo">84155</td>
                <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                <td></td>
                <td class="codigo"></td>
                <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
            </tr>
            <tr>
                <td>Fosfatasa Alcalina</td>
                <td class="codigo">84075</td>
                <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                <td>Albumia</td>
                <td class="codigo">82040</td>
                <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                <td></td>
                <td class="codigo"></td>
                <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
            </tr>
            <tr>
                <td>Fosfatasa Acida</td>
                <td class="codigo">84060</td>
                <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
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
                <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                <td></td>
                <td class="codigo"></td>
                <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
            </tr>
            <tr>
                <td>Colesterol</td>
                <td class="codigo">82465</td>
                <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                <td>Carbamazepina</td>
                <td class="codigo">80156</td>
                <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                <td></td>
                <td class="codigo"></td>
                <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
            </tr>
            <tr>
                <td>HDL-Chol</td>
                <td class="codigo">83718</td>
                <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                <td>Fenitoina</td>
                <td class="codigo">80185</td>
                <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                <td></td>
                <td class="codigo"></td>
                <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
            </tr>
            <tr>
                <td>LDL-Chol</td>
                <td class="codigo">83721</td>
                <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                <td>Fenobarbital</td>
                <td class="codigo">80184</td>
                <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                <td></td>
                <td class="codigo"></td>
                <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
            </tr>
            <tr>
                <td>VLDL CHOL</td>
                <td class="codigo">83719</td>
                <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                <td>Teofililna</td>
                <td class="codigo">80198</td>
                <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                <td></td>
                <td class="codigo"></td>
                <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
            </tr>
            <tr>
                <td>Triglicéridos</td>
                <td class="codigo">84478</td>
                <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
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
            gap: 0px;
        }

        .form-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 5px;
        }

        .form-row-label {
            flex: 1;
            display: flex;
            gap: 30px;
            align-items: center;
        }

        .important-section {
            border: 1px solid #FF6634;
            background-color: #fff3e6;
        }

        .important-title {
            font-weight: bold;
            color: #FF6634;
        }

        .important-text {
            color: #FF6634;
        }

        .footer-banner {
            background-color: #FF6634;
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
    </style>
    <div class="form-container">
        <div class="form-row">
            <div class="form-row-label">
                NÚMERO DE PRUEBAS ORDENADAS <div class="box"></div>
            </div>
        </div>

        <div class="form-row">
            <div class="form-row-label">
                NOMBRE DEL MÉDICO SOLICITANTE <div class="text-line"></div>
            </div>
        </div>

        <div class="form-row">
            <div class="form-row-label">
                COLEGIADO No. <div class="text-line"></div> TELÉFONO <div class="text-line"></div> FAX <div
                    class="text-line"></div>
            </div>
            <div class="form-row-label">
                CORREO ELECTRONICO <div class="text-line"></div>
            </div>
        </div>

        <div class="form-row">
            <div class="form-row-label">
                FIRMA Y SELLO <div class="text-line"></div>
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

        <div class="document-footer">
            <div class="document-code">ROB. DG. 03</div>
            <div class="print-date">FECHA DE IMPRESION 16/02/2018</div>
        </div>
    </div>

    <div class="vertical-text">VER OBSERVACIONES AL DORSO</div>
</body>

</html>