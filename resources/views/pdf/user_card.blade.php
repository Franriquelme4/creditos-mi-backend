<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="utf-8">
<title>Tarjeta de control</title>
<style>
  /* Paleta tomada del logo: naranja #F37021 / carbón #1C1C1E */
  @page {
    size: legal landscape;
    margin: 5mm;
  }

  body {
    font-family: DejaVu Sans, sans-serif;
    font-size: 11px;
    line-height: 1.3;
    margin: 0;
    padding: 0;
    color: #3A3A3C;
    background: #ffffff;
  }

  .page-break { page-break-after: always; }

  .half-page {
    margin-left: 15mm;
    margin-top: 10mm;
    width: 38%;
    display: inline-block;
    vertical-align: top;
    padding: 2px;
    height: 165mm;
  }

  .half-page.right { margin-left: 2%; }

  /* Hoja 2 (tablas): baja un poco el contenido respecto a la hoja 1 */
  .half-page.tables { margin-top: 20mm; }

  /* Geometría idéntica a echeberria: 165mm + padding 6mm + borde 2px, radio 8px */
  .card {
    height: 165mm;
    background: #ffffff;
    border: 2px solid #1C1C1E;
    border-radius: 8px;
    padding: 6mm;
  }

  /* Páginas de tabla: mismo padding 4mm que el .table-side de echeberria */
  .card.table-side { padding: 4mm; }

  .card-inner { height: 100%; }

  /* Cabecera con logo */
  .logo {
    max-height: 20mm;
    max-width: 74mm;
    display: block;
    margin: 0 auto 2.5mm;
    position: relative;
    left: 50%;
    transform: translateX(-50%);
  }

  .rule-gold {
    border-top: 2px solid #1C1C1E;
    border-bottom: 0.8px solid #F37021;
    height: 0.8mm;
    margin-bottom: 3.5mm;
  }

  .title {
    text-align: center;
    font-size: 16px;
    font-weight: bold;
    color: #1C1C1E;
    margin-bottom: 3mm;
    text-transform: uppercase;
    letter-spacing: 2px;
  }

  .title .sub {
    display: block;
    font-size: 9.5px;
    font-weight: normal;
    letter-spacing: 3px;
    color: #F37021;
    margin-top: 1mm;
  }

  /* Aviso principal */
  .warning {
    background: #ffffff;
    border: 1.2px solid #1C1C1E;
    padding: 2.5mm;
    text-align: center;
    margin-bottom: 3mm;
    color: #1C1C1E;
    font-weight: bold;
    font-size: 13px;
    text-transform: uppercase;
    letter-spacing: 1.5px;
  }

  /* Datos del cliente */
  .block {
    border: 0.8px solid #1C1C1E;
    border-left: 4px solid #1C1C1E;
    background: #ffffff;
    margin-bottom: 3mm;
  }

  .block-head {
    background: #ffffff;
    color: #1C1C1E;
    border-bottom: 1.5px solid #F37021;
    font-size: 10.5px;
    font-weight: bold;
    text-transform: uppercase;
    letter-spacing: 2px;
    padding: 1.6mm 2.5mm;
  }

  .data-table {
    width: 100%;
    border-collapse: collapse;
    border: none;
  }

  .data-table td {
    border: none;
    border-bottom: 0.5px dotted #D9CBAF;
    background: transparent;
    padding: 1.2mm 2.5mm;
    text-align: left;
    vertical-align: middle;
  }

  .data-table tr:last-child td { border-bottom: none; }

  .data-table .label {
    width: 32%;
    font-size: 9.5px;
    text-transform: uppercase;
    letter-spacing: 0.8px;
    color: #5A5A5C;
  }

  .data-table .value {
    font-size: 13px;
    font-weight: bold;
    color: #1C1C1E;
  }

  .data-table .value.money {
    color: #1C1C1E;
    font-size: 14px;
  }

  /* Contacto */
  .contact {
    background: #ffffff;
    border: 1.2px solid #1C1C1E;
    padding: 2.5mm;
    text-align: center;
    color: #1C1C1E;
  }

  .contact .head {
    font-size: 10.5px;
    font-weight: bold;
    text-transform: uppercase;
    letter-spacing: 2.5px;
    color: #1C1C1E;
    padding-bottom: 1.2mm;
    margin-bottom: 1.5mm;
    border-bottom: 1px solid #F37021;
  }

  .contact .row {
    font-size: 13.5px;
    font-weight: bold;
    margin-bottom: 1.2mm;
  }

  .contact .row span {
    font-size: 9px;
    font-weight: normal;
    letter-spacing: 1px;
    text-transform: uppercase;
    color: #5A5A5C;
  }

  /* Tablas de pagos */
  .table-title {
    text-align: center;
    font-weight: bold;
    font-size: 13.5px;
    margin-bottom: 3mm;
    color: #1C1C1E;
    text-transform: uppercase;
    letter-spacing: 2px;
    border-bottom: 2px solid #F37021;
    padding-bottom: 2mm;
  }

  .table-title .iso {
    height: 5mm;
    vertical-align: middle;
    margin-right: 2mm;
  }

  table {
    width: 100%;
    border-collapse: collapse;
    font-size: 9px;
    border: 1.2px solid #1C1C1E;
  }

  th, td {
    padding: 1.6px 2px;
    text-align: center;
    border: 0.5px solid #1C1C1E;
  }

  th {
    background: #EDEDED;
    color: #1C1C1E;
    font-weight: bold;
    font-size: 9.5px;
    text-transform: uppercase;
    letter-spacing: 0.6px;
    border-color: #1C1C1E;
    border-bottom: 2px solid #F37021;
  }

  td {
    background: #ffffff;
    font-size: 12.5px;
    font-weight: bold;
    color: #1C1C1E;
  }

  tr:nth-child(even) td { background: #FBF8F2; }

  .amount {
    color: #1C1C1E;
    background: #F1EADC !important;
  }

  .col-num { width: 8%; }
  .col-date { width: 23%; }
  .col-amount { width: 23%; }
  .col-paid { width: 23%; }
  .col-sign { width: 23%; }

  /* Reverso: información y garantía */
  .reverse-title {
    text-align: center;
    font-size: 14px;
    font-weight: bold;
    color: #1C1C1E;
    margin-bottom: 3mm;
    text-transform: uppercase;
    letter-spacing: 2.5px;
    border-bottom: 2px solid #F37021;
    padding-bottom: 1.5mm;
  }

  .reverse-banner {
    background: #ffffff;
    color: #1C1C1E;
    text-align: center;
    font-size: 14px;
    font-weight: bold;
    padding: 2mm;
    margin-bottom: 2.5mm;
    border: 1.2px solid #1C1C1E;
    text-transform: uppercase;
    letter-spacing: 3px;
  }

  .reverse-list {
    background: #FBF8F2;
    border: 0.8px solid #1C1C1E;
    border-left: 4px solid #1C1C1E;
    padding: 2.5mm;
    font-size: 9.5px;
    line-height: 1.28;
    margin-bottom: 3mm;
  }

  .reverse-list p {
    margin: 0 0 1.5mm 0;
    color: #3A3A3C;
    text-align: justify;
  }

  .reverse-list p:last-child { margin-bottom: 0; }

  .reverse-list strong { color: #1C1C1E; }

  .guarantee {
    font-size: 10.5px;
    line-height: 1.3;
    text-align: justify;
    color: #1C1C1E;
  }

  .guarantee .fill {
    font-weight: bold;
    text-decoration: underline;
  }

  .guarantee-sign {
    margin-top: 6mm;
    font-size: 10.5px;
    font-weight: bold;
    text-transform: uppercase;
    letter-spacing: 1.5px;
    color: #1C1C1E;
  }

  .guarantee-sign .line {
    display: block;
    border-bottom: 0.6px solid #1C1C1E;
    width: 62mm;
    margin-bottom: 1.2mm;
  }

  .guarantee-dates {
    width: 100%;
    margin-top: 4mm;
    border: none;
  }

  .guarantee-dates td {
    border: none;
    background: transparent;
    text-align: left;
    padding: 0;
    font-size: 11px;
    font-weight: bold;
    color: #3A3A3C;
  }

  /* Rotación 180° solo para el contenido interno */
  .table-content-rotated {
    transform: rotate(180deg);
    transform-origin: center center;
    width: 100%;
    height: 100%;
  }
</style>
</head>
<body>

@php
$maxRows = 22; // Aumentamos filas para aprovechar espacio
$first = $installments->take($maxRows);
$second = $installments->skip($maxRows)->take($maxRows);
$padFirst = max(0, $maxRows - $first->count());
$padSecond = max(0, $maxRows - $second->count());
$cuota = $installments->first()->amount ?? $credit->fee_amount;
$dots = str_repeat('.', 45);
@endphp

<!-- PÁGINA 1: Reverso (información + garantía) -->
<div class="half-page">
  <div class="card">
    <div class="card-inner">
      <div class="reverse-title">Información Importante</div>

      <div class="reverse-banner">Exija su pagaré</div>

      <div class="reverse-list">
        <p>• Esta tarjeta <strong>no es comprobante de pago</strong>. Solicite siempre su <strong>recibo oficial</strong>.</p>
        <p>• <strong>Conserve su pagaré</strong> hasta la cancelación total del crédito.</p>
        <p>• Respete las fechas de vencimiento.</p>
        <p>• Canales de contacto: <strong>Alias celular 0971 584 096 (Ueno Bank)</strong> — <strong>Alias cédula 5.329.493 (Banco Familiar)</strong>.</p>
      </div>

      <div class="guarantee">
        El/la Señor/a <span class="fill">{{ $client->full_name ?? $dots }}</span>
        otorga como garantía de la cantidad de Gs. <span class="fill">{{ number_format($credit->amount, 0, ',', '.') }}</span>
        (<span class="fill">{{ $amount_in_words ?? '' }}</span>) las mercaderías (a precio de costo)
        existentes en <span class="fill">{{ $client->address ?? $dots }}</span>
        que manifiesta bajo fe y juramento, que son de mi propiedad y
        autoriza suficientemente a El(la) Señor(a) {{ $dots }}
        a apropiarse de las mismas, hasta completar la cantidad del monto adeudado,
        sin necesidad de interpelación judicial, en caso de que el pago no fuera posible
        con dinero en efectivo.
        Queda expresamente convenido que la falta de pago de 2 (dos) cuotas diarias consecutivas
        o 3 (tres) alternadas, producirá el vencimiento automático del presente documento,
        pudiendo el acreedor solicitar el pago inmediato del saldo total de la deuda,
        ya sea con dinero en efectivo o con mercaderías aptas para el consumo humano.
      </div>

      <div class="guarantee-sign">
        <span class="line"></span>
        Firma de conformidad y aceptación
      </div>

      <table class="guarantee-dates">
        <tr>
          <td>Fecha de emisión: {{ \Carbon\Carbon::parse($credit->start_date)->format('d / m / Y') }}</td>
        </tr>
      </table>
    </div>
  </div>
</div>

<!-- PÁGINA 1: Portada -->
<div class="half-page right">
  <div class="card">
    <div class="card-inner">
      <img class="logo" src="{{ public_path('creditos-mi-logo-horizontal.png') }}" alt="Créditos M.I">
      <div class="rule-gold"></div>

      <div class="title">
        Tarjeta de Control
        <span class="sub">Usuario</span>
      </div>

      <div class="warning">No válido como comprobante</div>

      <div class="block">
        <div class="block-head">Datos del Cliente</div>
        <table class="data-table">
          <tr>
            <td class="label">Cliente N°</td>
            <td class="value">{{ $client->id ?? '' }}</td>
          </tr>
          <tr>
            <td class="label">Titular</td>
            <td class="value">{{ $client->full_name ?? '' }}</td>
          </tr>
          <tr>
            <td class="label">Dirección</td>
            <td class="value">{{ $client->address ?? '' }}</td>
          </tr>
          <tr>
            <td class="label">Monto</td>
            <td class="value money">{{ number_format($credit->amount, 0, ',', '.') }} Gs.</td>
          </tr>
          <tr>
            <td class="label">Cuota</td>
            <td class="value money">{{ number_format($cuota, 0, ',', '.') }} Gs.</td>
          </tr>
        </table>
      </div>

      <div class="contact">
        <div class="head">Contacto</div>
        <div class="row"><span>Alias Ueno Bank:</span> 0971 584 096</div>
        <div class="row"><span>Alias Banco Familiar:</span> 5.329.493</div>
      </div>
    </div>
  </div>
</div>

<div class="page-break"></div>

<!-- PÁGINA 2: Tablas -->
<div class="half-page tables">
  <div class="card table-side">
    <div class="card-inner">
      <div class="table-content-rotated">
        <div class="table-title">
          <img class="iso" src="{{ public_path('creditos-mi-isotipo.png') }}" alt="">
          Control de Pagos (cont.)
        </div>
        <table>
          <thead>
            <tr>
              <th class="col-num">Nº</th>
              <th class="col-date">Vencimiento</th>
              <th class="col-amount">Cuota</th>
              <th class="col-paid">Fecha Pago</th>
              <th class="col-sign">Firma</th>
            </tr>
          </thead>
          <tbody>
            @foreach($second as $item)
            @php
              $lastPayment = $item->payments->first();
              $statusSlug = optional($item->status)->slug;
              $signLabel = $statusSlug === 'pagado' ? 'PAGADO' : ($statusSlug === 'parcialmente-pagado' ? 'PARCIAL' : '');
              $signColor = $statusSlug === 'pagado' ? '#1f7a1f' : ($statusSlug === 'parcialmente-pagado' ? '#b8860b' : '#1C1C1E');
            @endphp
            <tr>
              <td>{{ $item->number }}</td>
              <td>{{ \Carbon\Carbon::parse($item->expiration_date)->format('d/m/Y') }}</td>
              <td class="amount">{{ number_format($item->amount, 0, ',', '.') }}</td>
              <td>{{ $lastPayment ? \Carbon\Carbon::parse($lastPayment->payment_date)->format('d/m/Y') : '' }}</td>
              <td style="color: {{ $signColor }}; text-transform: uppercase;">{{ $signLabel }}</td>
            </tr>
            @endforeach
            @for($i = 0; $i < $padSecond; $i++)
            <tr>
              <td>&nbsp;</td>
              <td></td>
              <td></td>
              <td></td>
              <td></td>
            </tr>
            @endfor
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

<div class="half-page right tables">
  <div class="card table-side">
    <div class="card-inner">
      <div class="table-content-rotated">
        <div class="table-title">
          <img class="iso" src="{{ public_path('creditos-mi-isotipo.png') }}" alt="">
          Control de Pagos
        </div>
        <table>
          <thead>
            <tr>
              <th class="col-num">Nº</th>
              <th class="col-date">Vencimiento</th>
              <th class="col-amount">Cuota</th>
              <th class="col-paid">Fecha Pago</th>
              <th class="col-sign">Firma</th>
            </tr>
          </thead>
          <tbody>
            @foreach($first as $item)
            @php
              $lastPayment = $item->payments->first();
              $statusSlug = optional($item->status)->slug;
              $signLabel = $statusSlug === 'pagado' ? 'PAGADO' : ($statusSlug === 'parcialmente-pagado' ? 'PARCIAL' : '');
              $signColor = $statusSlug === 'pagado' ? '#1f7a1f' : ($statusSlug === 'parcialmente-pagado' ? '#b8860b' : '#1C1C1E');
            @endphp
            <tr>
              <td>{{ $item->number }}</td>
              <td>{{ \Carbon\Carbon::parse($item->expiration_date)->format('d/m/Y') }}</td>
              <td class="amount">{{ number_format($item->amount, 0, ',', '.') }}</td>
              <td>{{ $lastPayment ? \Carbon\Carbon::parse($lastPayment->payment_date)->format('d/m/Y') : '' }}</td>
              <td style="color: {{ $signColor }}; text-transform: uppercase;">{{ $signLabel }}</td>
            </tr>
            @endforeach
            @for($i = 0; $i < $padFirst; $i++)
            <tr>
              <td>&nbsp;</td>
              <td></td>
              <td></td>
              <td></td>
              <td></td>
            </tr>
            @endfor
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

</body>
</html>
