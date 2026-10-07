<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Comprobante de Pago de Salario</title>
    <style>
        @page { margin: 10mm 14mm; }

        body {
            font-family: DejaVu Sans, Arial, sans-serif;
            font-size: 9px;
            color: #2c3e50;
            margin: 0;
            padding: 0;
        }

        .header {
            text-align: center;
            padding-bottom: 3mm;
            border-bottom: 2px solid #1f4e79;
            margin-bottom: 3mm;
        }
        .header .logo { max-height: 35px; margin-bottom: 1mm; }
        .header .company { font-size: 15px; font-weight: bold; color: #1f4e79; text-transform: uppercase; letter-spacing: 2px; margin: 0; }
        .header .subtitle { font-size: 10px; color: #666; margin: 1px 0 0 0; }

        .badge { float: right; background: #1f4e79; color: #fff; font-size: 9px; font-weight: bold; padding: 2px 8px; border-radius: 3px; }

        .info-row { width: 100%; border-collapse: collapse; margin-bottom: 2mm; }
        .info-row td { border: none; vertical-align: top; padding: 0; }

        .info-box { background: #f0f5fa; border-left: 3px solid #1f4e79; border-radius: 2px; padding: 2mm 3mm; margin-bottom: 1.5mm; }
        .info-box .lbl { font-size: 7px; text-transform: uppercase; color: #888; letter-spacing: 0.3px; }
        .info-box .val { font-size: 10px; font-weight: bold; color: #1f4e79; }

        .amount-box { background: #1f4e79; border-radius: 3px; padding: 3mm; text-align: center; margin-bottom: 1.5mm; }
        .amount-box .lbl { font-size: 7px; text-transform: uppercase; color: #a8c4dd; }
        .amount-box .val { font-size: 14px; font-weight: bold; color: #fff; }

        .det-row { width: 100%; border-collapse: collapse; }
        .det-row td { border: none; padding: 0.5mm 0; font-size: 9px; }
        .det-row .dl { color: #777; }
        .det-row .dv { text-align: right; font-weight: bold; color: #333; }

        .stitle { font-weight: bold; font-size: 9px; text-transform: uppercase; letter-spacing: 0.5px; color: #1f4e79; border-bottom: 1.5px solid #1f4e79; padding-bottom: 1mm; margin: 3mm 0 2mm 0; }

        table.dt { width: 100%; border-collapse: collapse; margin-bottom: 2mm; font-size: 9px; }
        table.dt th { background: #1f4e79; color: #fff; font-size: 8px; text-transform: uppercase; padding: 2px 4px; border: 1px solid #1f4e79; text-align: left; }
        table.dt td { padding: 2px 4px; border: 1px solid #d0d7de; }
        table.dt tr:nth-child(even) td { background: #f7f9fb; }
        table.dt .empty td { text-align: center; color: #999; font-style: italic; }
        table.dt tfoot th { background: #e3edf5; color: #1f4e79; border: 1px solid #b8cce0; font-size: 9px; }

        .r { text-align: right; }
        .c { text-align: center; }

        .sum { width: 100%; border-collapse: collapse; margin-bottom: 2mm; }
        .sum td { border: none; padding: 2px 4px; font-size: 9px; }
        .sum .row { border-bottom: 1px solid #e0e0e0; }
        .sum .total { background: #1f4e79; border-radius: 3px; }
        .sum .total td { color: #fff; font-weight: bold; font-size: 10px; padding: 3px 6px; }

        .obs { background: #f0f5fa; border-left: 3px solid #1f4e79; border-radius: 2px; padding: 2mm 3mm; margin-bottom: 2mm; font-size: 9px; color: #444; }
        .obs .lbl { font-size: 7px; text-transform: uppercase; color: #888; }

        .sigs { width: 100%; border-collapse: collapse; margin-top: 12mm; }
        .sigs td { border: none; width: 40%; text-align: center; vertical-align: bottom; padding-top: 12mm; }
        .sigs td.sp { width: 20%; }
        .sigs .line { border-top: 1px solid #333; padding-top: 2px; font-size: 8px; color: #555; }
        .sigs .name { font-size: 9px; font-weight: bold; color: #1f4e79; }

        .footer { text-align: center; font-size: 7px; color: #aaa; border-top: 1px solid #e0e0e0; padding-top: 1mm; margin-top: 5mm; }
    </style>
</head>
<body>

@php
    $companyName = 'Créditos M.I';
    $employeePerson = $employee?->person;
    $collectorPerson = $collector?->person;
@endphp

<div class="header">
    @if(file_exists(public_path('creditos-mi-logo-horizontal.png')))
        <img class="logo" src="{{ public_path('creditos-mi-logo-horizontal.png') }}" alt="Logo">
    @endif
    <div class="company">{{ $companyName }}</div>
    <div class="subtitle">Comprobante de Pago de Salario</div>
</div>

<div><span class="badge">Nº {{ str_pad($salaryPayment->id, 6, '0', STR_PAD_LEFT) }}</span></div>

<table class="info-row">
    <tr>
        <td style="width:55%; padding-right: 3mm;">
            <div class="info-box">
                <span class="lbl">Fecha de pago</span><br>
                <span class="val">{{ optional($salaryPayment->payment_date)->format('d/m/Y') }}</span>
            </div>
            <div class="info-box">
                <span class="lbl">Período</span><br>
                <span class="val">{{ optional($salaryPayment->period_start)->format('d/m/Y') }} &mdash; {{ optional($salaryPayment->period_end)->format('d/m/Y') }}</span>
            </div>
            <table class="det-row">
                <tr><td class="dl">Salario base</td><td class="dv">{{ number_format($salary->base_amount ?? 0, 0, ',', '.') }}</td></tr>
                <tr><td class="dl">Tipo de salario</td><td class="dv">{{ $salary->salaryType->name ?? '-' }}</td></tr>
            </table>
        </td>
        <td style="width:45%;">
            <div class="amount-box">
                <span class="lbl">Monto total pagado</span><br>
                <span class="val">{{ number_format($salaryPayment->total_amount, 0, ',', '.') }}</span>
            </div>
        </td>
    </tr>
</table>

<div class="stitle">Datos del personal</div>
<table class="dt">
    <thead><tr><th>Nombre</th><th>Documento</th><th>Teléfono</th><th>Ciudad</th></tr></thead>
    <tbody><tr>
        <td>{{ $employeePerson->full_name ?? $employee?->name ?? '-' }}</td>
        <td>{{ $employeePerson->document ?? '-' }}</td>
        <td>{{ $employeePerson->phone ?? '-' }}</td>
        <td>{{ $employeePerson->city ?? '-' }}</td>
    </tr></tbody>
</table>

<div class="stitle">Adelantos en el período</div>
<table class="dt">
    <thead><tr><th class="c" style="width:7%;">#</th><th style="width:18%;">Fecha</th><th>Descripción</th><th class="r" style="width:20%;">Monto</th></tr></thead>
    <tbody>
        @forelse($advances as $i => $adv)
        <tr>
            <td class="c">{{ $i + 1 }}</td>
            <td>{{ optional($adv->movement_date)->format('d/m/Y') }}</td>
            <td>{{ $adv->description ?? 'Adelanto de salario' }}</td>
            <td class="r">{{ number_format($adv->amount, 0, ',', '.') }}</td>
        </tr>
        @empty
        <tr class="empty"><td colspan="4">Sin adelantos en este período.</td></tr>
        @endforelse
    </tbody>
    <tfoot><tr><th colspan="3" class="r">Total adelantos</th><th class="r">{{ number_format($totalAdvances, 0, ',', '.') }}</th></tr></tfoot>
</table>

<div class="stitle">Cuotas de préstamo en el período</div>
<table class="dt">
    <thead><tr><th class="c" style="width:7%;">#</th><th style="width:18%;">Fecha</th><th>Descripción</th><th class="r" style="width:20%;">Monto</th></tr></thead>
    <tbody>
        @forelse($loanInstallments as $i => $inst)
        <tr>
            <td class="c">{{ $i + 1 }}</td>
            <td>{{ optional($inst->movement_date)->format('d/m/Y') }}</td>
            <td>
                {{ $inst->description ?? 'Cuota de préstamo' }}
                @if($inst->employeeLoan)
                    <span style="color:#999;">(Préstamo #{{ $inst->employeeLoan->id }})</span>
                @endif
            </td>
            <td class="r">{{ number_format($inst->amount, 0, ',', '.') }}</td>
        </tr>
        @empty
        <tr class="empty"><td colspan="4">Sin cuotas de préstamo en este período.</td></tr>
        @endforelse
    </tbody>
    <tfoot><tr><th colspan="3" class="r">Total cuotas de préstamo</th><th class="r">{{ number_format($totalLoanInstallments, 0, ',', '.') }}</th></tr></tfoot>
</table>

<div class="stitle">Resumen</div>
<table class="sum">
    <tr class="row"><td>Salario base del período</td><td class="r">{{ number_format($salary->base_amount ?? 0, 0, ',', '.') }}</td></tr>
    <tr class="row"><td>(-) Adelantos descontados</td><td class="r">{{ number_format($totalAdvances, 0, ',', '.') }}</td></tr>
    <tr class="row"><td>(-) Cuotas de préstamo descontadas</td><td class="r">{{ number_format($totalLoanInstallments, 0, ',', '.') }}</td></tr>
    <tr class="total"><td>Neto pagado</td><td class="r">{{ number_format($salaryPayment->total_amount, 0, ',', '.') }}</td></tr>
</table>

@if($salaryPayment->description)
<div class="obs"><span class="lbl">Observaciones</span><br>{{ $salaryPayment->description }}</div>
@endif

<table class="sigs">
    <tr>
        <td><div class="line">Firma del personal</div><div class="name">{{ $employeePerson->full_name ?? $employee?->name ?? '' }}</div></td>
        <td class="sp"></td>
        <td><div class="line">Firma del responsable</div><div class="name">{{ $collectorPerson->full_name ?? $collector?->name ?? '' }}</div></td>
    </tr>
</table>

<div class="footer">{{ $companyName }} &middot; Generado el {{ now()->format('d/m/Y H:i') }} &middot; Documento no fiscal</div>

</body>
</html>
