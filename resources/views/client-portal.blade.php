<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <meta name="theme-color" content="#F37021">
    <title>Mis Créditos | Créditos M.I</title>
    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any">
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    <link rel="apple-touch-icon" href="{{ asset('apple-touch-icon.png') }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdn.jsdelivr.net/npm/@mdi/font@7.4.47/css/materialdesignicons.min.css" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        brand: {
                            50: '#fff5ee',
                            100: '#ffe6d5',
                            200: '#fec9a8',
                            500: '#f37021',
                            600: '#e05d10',
                            700: '#b9470a',
                            800: '#93390d',
                        },
                        ink: {
                            900: '#1f2937',
                            700: '#374151',
                            500: '#6b7280',
                            400: '#9ca3af',
                        }
                    }
                }
            }
        }
    </script>
    <style>
        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
            background-color: #f5f5f5;
        }

        .card {
            background: #ffffff;
            border-radius: 16px;
            box-shadow: 0 1px 2px rgba(0, 0, 0, 0.04), 0 1px 3px rgba(0, 0, 0, 0.06);
        }

        .icon-pill {
            background-color: #fff5ee;
            color: #e05d10;
        }

        .progress-track {
            background-color: #e5e7eb;
        }
    </style>
</head>

<body class="min-h-screen antialiased text-ink-900">

    @php
        $statusStyles = [
            'pendiente' => ['bg' => 'bg-gray-100', 'text' => 'text-gray-600', 'icon' => 'mdi-clock-outline'],
            'activo' => ['bg' => 'bg-blue-50', 'text' => 'text-blue-600', 'icon' => 'mdi-cash-multiple'],
            'pagado' => ['bg' => 'bg-green-100', 'text' => 'text-green-700', 'icon' => 'mdi-check-circle'],
            'completo' => ['bg' => 'bg-green-100', 'text' => 'text-green-700', 'icon' => 'mdi-check-decagram'],
            'vencido' => ['bg' => 'bg-rose-50', 'text' => 'text-rose-600', 'icon' => 'mdi-alert-circle'],
            'parcialmente-pagado' => ['bg' => 'bg-amber-50', 'text' => 'text-amber-600', 'icon' => 'mdi-progress-clock'],
            'moroso' => ['bg' => 'bg-rose-50', 'text' => 'text-rose-600', 'icon' => 'mdi-account-alert'],
            'cancelado' => ['bg' => 'bg-gray-100', 'text' => 'text-gray-500', 'icon' => 'mdi-close-circle'],
        ];

        $guarani = function ($amount) {
            return number_format((int) ($amount ?? 0), 0, ',', '.') . ' Gs';
        };
    @endphp

    <div class="mx-auto max-w-2xl px-4 pb-16 pt-6 sm:px-6">

        <!-- Header con logo -->
        <div class="card overflow-hidden">
            <div class="flex flex-col items-center px-6 pb-6 pt-8 text-center">
                <img src="{{ asset('creditos-mi-logo.svg') }}" alt="Créditos M.I - Casa de Crédito"
                    class="h-40 w-auto max-w-full object-contain sm:h-48">
                <p class="mt-4 text-sm text-ink-500">Consultá el estado de tus créditos y cuotas</p>
            </div>

            <!-- Buscador -->
            <form method="GET" action="{{ route('client.portal') }}"
                class="border-t border-gray-100 px-5 py-5 sm:px-6">
                <label for="documento" class="block text-sm font-semibold text-ink-700">
                    Número de documento
                </label>
                <div class="mt-2 flex flex-col gap-2 sm:flex-row">
                    <div class="relative flex-1">
                        <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-ink-400">
                            <i class="mdi mdi-card-account-details text-xl"></i>
                        </span>
                        <input type="text" name="documento" id="documento" value="{{ $document }}"
                            inputmode="numeric" autocomplete="off" placeholder="Ej: 1234567" required
                            class="w-full rounded-xl border border-gray-200 bg-white py-3 pl-11 pr-4 text-base text-ink-900 placeholder-ink-400 shadow-sm focus:border-brand-600 focus:outline-none focus:ring-2 focus:ring-brand-100">
                    </div>
                    <button type="submit"
                        class="inline-flex items-center justify-center gap-2 rounded-xl bg-brand-600 px-6 py-3 text-base font-semibold text-white shadow-sm transition hover:bg-brand-700 active:scale-[0.98]">
                        <i class="mdi mdi-magnify text-xl"></i>
                        Consultar
                    </button>
                </div>
            </form>

            <!-- Datos para transferencia -->
            <details class="group border-t border-gray-100">
                <summary class="flex cursor-pointer list-none items-center justify-between gap-3 px-5 py-4 hover:bg-gray-50 sm:px-6">
                    <div class="flex items-center gap-3">
                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full icon-pill">
                            <i class="mdi mdi-bank-transfer text-xl"></i>
                        </div>
                        <div>
                            <p class="text-sm font-semibold text-ink-900">Datos para transferencia</p>
                            <p class="text-xs text-ink-500">Tocá para ver los alias</p>
                        </div>
                    </div>
                    <i class="mdi mdi-chevron-down text-2xl text-ink-400 transition-transform group-open:rotate-180"></i>
                </summary>

                <div class="space-y-3 border-t border-gray-100 bg-gray-50/60 px-5 py-4 sm:px-6">
                    <div class="rounded-xl border border-gray-200 bg-white p-4">
                        <dl class="space-y-1.5 text-sm">
                            <div class="flex justify-between gap-3">
                                <dt class="text-ink-500">Alias celular · Ueno Bank</dt>
                                <dd class="font-semibold text-ink-900">0971 584 096</dd>
                            </div>
                            <div class="flex justify-between gap-3">
                                <dt class="text-ink-500">Alias cédula · Banco Familiar</dt>
                                <dd class="font-semibold text-ink-900">5.329.493</dd>
                            </div>
                        </dl>
                    </div>
                </div>
            </details>
        </div>

        @if ($notFound)
            <div class="mt-4 card border border-rose-100 p-5">
                <div class="flex items-start gap-3 text-rose-600">
                    <i class="mdi mdi-alert-circle text-2xl"></i>
                    <div>
                        <p class="font-semibold">No encontramos un cliente con ese documento.</p>
                        <p class="mt-1 text-sm text-rose-500">Verificá el número e intentá nuevamente.</p>
                    </div>
                </div>
            </div>
        @endif

        @if ($client)
            @php
                // Detectar cuotas vencidas con más de 15 días de atraso (con saldo pendiente)
                $today = \Carbon\Carbon::today();
                $maxDaysLate = 0;
                $lateInstallmentsCount = 0;
                $lateAmount = 0;

                foreach ($client->credits as $c) {
                    foreach ($c->installments as $inst) {
                        $instRem = $inst->amount - $inst->paid_amount;
                        if ($instRem <= 0 || !$inst->expiration_date) {
                            continue;
                        }
                        $exp = \Carbon\Carbon::parse($inst->expiration_date)->startOfDay();
                        if ($exp->lt($today)) {
                            $daysLate = $exp->diffInDays($today);
                            if ($daysLate > 15) {
                                $lateInstallmentsCount++;
                                $lateAmount += $instRem;
                                $maxDaysLate = max($maxDaysLate, $daysLate);
                            }
                        }
                    }
                }
            @endphp

            @if ($lateInstallmentsCount > 0)
                <!-- Alerta de mora (cuotas con más de 15 días de atraso) -->
                <div class="mt-5 overflow-hidden rounded-2xl border-2 border-rose-300 bg-rose-50 shadow-sm">
                    <div class="flex items-center gap-2 bg-rose-600 px-4 py-2.5 text-white">
                        <i class="mdi mdi-alert-octagon text-xl"></i>
                        <p class="text-sm font-bold uppercase tracking-wide">Atención: tenés pagos atrasados</p>
                    </div>
                    <div class="flex items-start gap-3 px-4 py-4">
                        <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full bg-rose-100 text-rose-600">
                            <i class="mdi mdi-account-alert text-2xl"></i>
                        </div>
                        <div class="min-w-0 flex-1">
                            <p class="text-base font-bold text-rose-700">
                                Tenés {{ $lateInstallmentsCount }}
                                {{ $lateInstallmentsCount === 1 ? 'cuota con más de 15 días de atraso' : 'cuotas con más de 15 días de atraso' }}.
                            </p>
                            <p class="mt-1 text-sm text-rose-600">
                                La cuota más atrasada acumula <span class="font-bold">{{ $maxDaysLate }} días</span> de mora,
                                con un saldo vencido de <span class="font-bold">{{ $guarani($lateAmount) }}</span>.
                            </p>
                            <p class="mt-2 text-sm text-rose-700">
                                Mantener tus cuotas al día evita afectar tu historial crediticio.
                                Te recomendamos regularizar tu situación lo antes posible. 🙏
                            </p>
                        </div>
                    </div>
                </div>
            @endif

            <!-- Saludo -->
            <div class="mt-5 px-1">
                <h2 class="text-2xl font-bold text-ink-900 sm:text-3xl">
                    ¡Hola, {{ $client->name }}! 👋
                </h2>
                <p class="mt-1 text-sm text-ink-500">
                    Doc. {{ $client->document }} · Aquí está el resumen de tus créditos
                </p>
            </div>

            <!-- Tarjetas de resumen -->
            <div class="mt-4 grid grid-cols-2 gap-3">
                <div class="card p-4 col-span-2">
                    <div class="flex items-center gap-3">
                        <div class="flex h-12 w-12 items-center justify-center rounded-full icon-pill">
                            <i class="mdi mdi-credit-card-outline text-2xl"></i>
                        </div>
                        <div class="min-w-0 flex-1">
                            <p class="text-sm text-ink-500">Saldo pendiente total</p>
                            <p class="text-2xl font-bold text-ink-900">{{ $guarani($totals['remaining_amount']) }}</p>
                        </div>
                    </div>
                </div>

                <div class="card p-4">
                    <div class="flex items-center gap-3">
                        <div class="flex h-11 w-11 items-center justify-center rounded-full icon-pill">
                            <i class="mdi mdi-cash-multiple text-xl"></i>
                        </div>
                        <div class="min-w-0">
                            <p class="text-xs text-ink-500">Total créditos</p>
                            <p class="text-xl font-bold text-ink-900">{{ $totals['credits_count'] }}</p>
                        </div>
                    </div>
                </div>

                <div class="card p-4">
                    <div class="flex items-center gap-3">
                        <div
                            class="flex h-11 w-11 items-center justify-center rounded-full {{ $totals['overdue_count'] > 0 ? 'bg-rose-50 text-rose-600' : 'icon-pill' }}">
                            <i class="mdi mdi-alert-circle-outline text-xl"></i>
                        </div>
                        <div class="min-w-0">
                            <p class="text-xs text-ink-500">Cuotas vencidas</p>
                            <p
                                class="text-xl font-bold {{ $totals['overdue_count'] > 0 ? 'text-rose-600' : 'text-ink-900' }}">
                                {{ $totals['overdue_count'] }}
                            </p>
                        </div>
                    </div>
                </div>

                <div class="card p-4 col-span-2 sm:col-span-1">
                    <div class="flex items-center gap-3">
                        <div class="flex h-11 w-11 items-center justify-center rounded-full icon-pill">
                            <i class="mdi mdi-check-circle-outline text-xl"></i>
                        </div>
                        <div class="min-w-0">
                            <p class="text-xs text-ink-500">Total pagado</p>
                            <p class="text-lg font-bold text-green-700">{{ $guarani($totals['paid_amount']) }}</p>
                        </div>
                    </div>
                </div>

                <div class="card p-4 col-span-2 sm:col-span-1">
                    <div class="flex items-center gap-3">
                        <div class="flex h-11 w-11 items-center justify-center rounded-full icon-pill">
                            <i class="mdi mdi-cash-fast text-xl"></i>
                        </div>
                        <div class="min-w-0">
                            <p class="text-xs text-ink-500">Total a pagar</p>
                            <p class="text-lg font-bold text-ink-900">{{ $guarani($totals['total_amount']) }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Créditos -->
            @if ($client->credits->isEmpty())
                <div class="mt-6 card p-8 text-center">
                    <i class="mdi mdi-folder-open-outline text-5xl text-ink-400"></i>
                    <p class="mt-3 font-semibold text-ink-700">No tenés créditos registrados.</p>
                </div>
            @else
                <h3 class="mt-6 mb-3 px-1 text-xs font-semibold uppercase tracking-wider text-ink-500">
                    Tus créditos
                </h3>

                @foreach ($client->credits as $credit)
                    @php
                        $remaining = $credit->total_amount - $credit->paid_amount;
                        $progress =
                            $credit->total_amount > 0 ? min(100, round(($credit->paid_amount / $credit->total_amount) * 100)) : 0;
                        $creditStatus = $credit->status?->slug ?? 'pendiente';
                        $cs = $statusStyles[$creditStatus] ?? $statusStyles['pendiente'];
                    @endphp

                    <details class="group mb-3 card overflow-hidden" @if($loop->first) open @endif>
                        <summary class="flex cursor-pointer list-none items-start gap-3 p-4 hover:bg-gray-50">
                            <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl icon-pill">
                                <i class="mdi mdi-package-variant-closed text-2xl"></i>
                            </div>
                            <div class="min-w-0 flex-1">
                                <div class="flex flex-wrap items-center gap-2">
                                    <h4 class="font-bold text-ink-900">
                                        {{ $credit->product?->name ?? 'Crédito #' . $credit->id }}
                                    </h4>
                                    <span
                                        class="inline-flex items-center gap-1 rounded-full {{ $cs['bg'] }} px-2.5 py-0.5 text-xs font-semibold {{ $cs['text'] }}">
                                        <i class="mdi {{ $cs['icon'] }}"></i>
                                        {{ $credit->status?->name ?? 'Sin estado' }}
                                    </span>
                                </div>
                                <p class="mt-0.5 text-xs text-ink-500">
                                    Inicio: {{ \Carbon\Carbon::parse($credit->start_date)->format('d/m/Y') }}
                                    @if ($credit->end_date)
                                        · Fin: {{ \Carbon\Carbon::parse($credit->end_date)->format('d/m/Y') }}
                                    @endif
                                </p>
                                <div class="mt-3 flex items-end justify-between gap-2">
                                    <div>
                                        <p class="text-xs text-ink-500">Saldo pendiente</p>
                                        <p
                                            class="text-xl font-bold {{ $remaining > 0 ? 'text-ink-900' : 'text-green-700' }}">
                                            {{ $guarani($remaining) }}
                                        </p>
                                    </div>
                                    <i
                                        class="mdi mdi-chevron-down text-2xl text-ink-400 transition-transform group-open:rotate-180"></i>
                                </div>
                                <div class="mt-3">
                                    <div class="flex justify-between text-xs text-ink-500">
                                        <span>{{ $progress }}% pagado</span>
                                        <span>{{ $guarani($credit->paid_amount) }} / {{ $guarani($credit->total_amount) }}</span>
                                    </div>
                                    <div class="mt-1 h-2 w-full overflow-hidden rounded-full progress-track">
                                        <div class="h-full rounded-full bg-brand-500 transition-all"
                                            style="width: {{ $progress }}%"></div>
                                    </div>
                                </div>
                            </div>
                        </summary>

                        <div class="border-t border-gray-100 bg-gray-50/60 px-4 py-3">
                            @if ($credit->installments->isEmpty())
                                <p class="py-4 text-center text-sm text-ink-500">Sin cuotas cargadas.</p>
                            @else
                                <ul class="divide-y divide-gray-200">
                                    @foreach ($credit->installments as $installment)
                                        @php
                                            $is = $statusStyles[$installment->status?->slug ?? 'pendiente'] ?? $statusStyles['pendiente'];
                                            $instRemaining = $installment->amount - $installment->paid_amount;
                                            // Fecha y hora del último pago registrado (si la cuota ya fue saldada)
                                            $lastPaymentAt = $installment->payments->last()?->created_at;
                                            $isPaid = $instRemaining <= 0 && $installment->payments->isNotEmpty();
                                        @endphp
                                        <li class="flex items-center gap-3 py-3">
                                            <div
                                                class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full {{ $is['bg'] }} {{ $is['text'] }}">
                                                <i class="mdi {{ $is['icon'] }}"></i>
                                            </div>
                                            <div class="min-w-0 flex-1">
                                                <div class="flex items-center justify-between gap-2">
                                                    <p class="font-semibold text-ink-900">
                                                        Cuota #{{ $installment->number }}
                                                    </p>
                                                    <p
                                                        class="font-bold {{ $instRemaining > 0 ? 'text-ink-900' : 'text-green-700' }}">
                                                        {{ $guarani($instRemaining) }}
                                                    </p>
                                                </div>
                                                <div class="flex items-center justify-between text-xs text-ink-500">
                                                    <span>
                                                        <i class="mdi mdi-calendar-outline"></i>
                                                        {{ \Carbon\Carbon::parse($installment->expiration_date)->format('d/m/Y') }}
                                                    </span>
                                                    <span class="font-medium {{ $is['text'] }}">
                                                        {{ $installment->status?->name ?? 'Pendiente' }}
                                                    </span>
                                                </div>
                                                @if ($isPaid && $lastPaymentAt)
                                                    <p class="mt-1 inline-flex items-center gap-1 text-xs font-medium text-green-700">
                                                        <i class="mdi mdi-check-circle"></i>
                                                        Pagado el {{ \Carbon\Carbon::parse($lastPaymentAt)->format('d/m/Y') }}
                                                    </p>
                                                @endif
                                            </div>
                                        </li>
                                    @endforeach
                                </ul>
                            @endif
                        </div>
                    </details>
                @endforeach
            @endif
        @endif

        @if (!$client && !$notFound)
            <div class="mt-8 text-center text-sm text-ink-500">
                <i class="mdi mdi-information-outline"></i>
                Ingresá tu número de documento para consultar tus créditos.
            </div>
        @endif

        <p class="mt-10 text-center text-xs text-ink-400">
            © {{ date('Y') }} FR DEVELOPMENT · TODOS LOS DERECHOS RESERVADOS
        </p>
    </div>

</body>

</html>
