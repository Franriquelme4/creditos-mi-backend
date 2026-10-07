<?php

namespace App\Http\Controllers;

use App\Models\Credit;
use App\Models\Payment;
use App\Traits\ApiGeneralResponser;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;

/**
 * Reporte de Ganancias.
 *
 * La "ganancia" corresponde al INTERÉS ganado por día proveniente de cada cuota
 * pagada. El sistema no almacena el interés desagregado por pago, por lo que se
 * calcula proporcionalmente sobre cada pago en base a la composición del crédito:
 *
 *   interés = monto_pagado * (credit.total_amount - credit.amount) / credit.total_amount
 *   capital = monto_pagado - interés
 *
 * Es decir, cada guaraní cobrado aporta interés en la misma proporción que el
 * interés representa sobre el total del crédito.
 */
class EarningsController extends Controller
{
    use ApiGeneralResponser;

    public function index(Request $request)
    {
        $from = $request->query('from')
            ? Carbon::parse($request->query('from'))->startOfDay()
            : Carbon::today()->subDays(13)->startOfDay();

        $to = $request->query('to')
            ? Carbon::parse($request->query('to'))->endOfDay()
            : Carbon::today()->endOfDay();

        $today = Carbon::today();

        // ─── Serie diaria del rango seleccionado ──────────────────────────
        $rangePayments = Payment::with(['creditInstallment.credit.installmentType'])
            ->whereBetween('payment_date', [$from->toDateString(), $to->toDateString()])
            ->get();

        $daily = $this->buildDailySeries($rangePayments, $from, $to);
        $byProduct = $this->buildByProduct($rangePayments);

        // ─── Resumen de hoy + detalle de cuotas pagadas hoy ───────────────
        $todayPayments = Payment::with(['creditInstallment.credit.client', 'creditInstallment.credit.installments'])
            ->whereDate('payment_date', $today->toDateString())
            ->orderBy('created_at')
            ->get();

        $todayInterest = 0;
        $todayCapital = 0;
        $todayList = [];

        foreach ($todayPayments as $payment) {
            $credit = $payment->creditInstallment?->credit;
            $interest = $this->interestPortion($payment->amount, $credit);
            $capital = $payment->amount - $interest;

            $todayInterest += $interest;
            $todayCapital += $capital;

            $client = $credit?->client;

            $todayList[] = [
                'id' => $payment->id,
                'client' => $client ? trim("{$client->name} {$client->last_name}") : 'Sin cliente',
                'credit_id' => $credit?->id,
                'installment' => $payment->creditInstallment?->number
                    ? $payment->creditInstallment->number . '/' . ($credit?->installments?->count() ?? '?')
                    : '-',
                'capital' => $capital,
                'interest' => $interest,
                'time' => Carbon::parse($payment->created_at)->format('H:i'),
            ];
        }

        $todayInstallmentsCount = $todayPayments->pluck('credit_installment_id')->unique()->count();

        // ─── Resumen del mes en curso ─────────────────────────────────────
        $monthStart = $today->copy()->startOfMonth();

        $monthPayments = Payment::with('creditInstallment.credit')
            ->whereBetween('payment_date', [$monthStart->toDateString(), $today->toDateString()])
            ->get();

        [$monthInterest, $monthCapital] = $this->sumInterestCapital($monthPayments);

        $daysElapsed = $today->day;
        $dailyAverage = $daysElapsed > 0 ? (int) round($monthInterest / $daysElapsed) : 0;
        $projection = (int) round($dailyAverage * $today->daysInMonth);
        $margin = $monthCapital > 0 ? round($monthInterest / $monthCapital * 100, 1) : 0;

        // Acumulado del mes (para el gráfico)
        $monthCumulative = $this->buildCumulative($monthPayments, $monthStart, $today);

        // ─── Comparativas ─────────────────────────────────────────────────
        $yesterdayInterest = $this->interestForDate($today->copy()->subDay());

        $lastMonthStart = $today->copy()->subMonthNoOverflow()->startOfMonth();
        $lastMonthEnd = $today->copy()->subMonthNoOverflow()->endOfMonth();

        $lastMonthPayments = Payment::with('creditInstallment.credit')
            ->whereBetween('payment_date', [$lastMonthStart->toDateString(), $lastMonthEnd->toDateString()])
            ->get();

        [$lastMonthInterest] = $this->sumInterestCapital($lastMonthPayments);

        // ─── Ganancia histórica acumulada (calculada sobre créditos) ──────
        $totalInterest = (int) Credit::all()->sum(function ($credit) {
            return $credit->total_amount > 0
                ? (int) round($credit->paid_amount * ($credit->total_amount - $credit->amount) / $credit->total_amount)
                : 0;
        });

        // ══════════════════════════════════════════════════════════════════
        // GANANCIA POR CRÉDITO OTORGADO
        // La ganancia = interés completo del crédito (total_amount - amount),
        // atribuida al día/mes en que se CREA el crédito (created_at).
        // Un crédito creado hoy suma de inmediato su interés completo.
        // ══════════════════════════════════════════════════════════════════
        $creditInterestSum = fn ($query) => (int) ($query->sum('total_amount') - $query->sum('amount'));

        // Resumen de hoy
        $creditsTodayInterest = $creditInterestSum(Credit::whereDate('created_at', $today->toDateString()));
        $creditsTodayCount = Credit::whereDate('created_at', $today->toDateString())->count();

        // Resumen del mes en curso
        $creditsMonthInterest = $creditInterestSum(
            Credit::whereYear('created_at', $today->year)->whereMonth('created_at', $today->month),
        );
        $creditsMonthCount = Credit::whereYear('created_at', $today->year)->whereMonth('created_at', $today->month)->count();

        // Mes anterior (para comparativa)
        $prevMonth = $today->copy()->subMonthNoOverflow();
        $creditsLastMonthInterest = $creditInterestSum(
            Credit::whereYear('created_at', $prevMonth->year)->whereMonth('created_at', $prevMonth->month),
        );

        // Histórico total
        $creditsTotalInterest = $creditInterestSum(Credit::query());

        // Créditos otorgados dentro del rango seleccionado
        $rangeCredits = Credit::with(['client', 'installmentType'])
            ->whereBetween('created_at', [$from->toDateTimeString(), $to->toDateTimeString()])
            ->orderBy('created_at', 'desc')
            ->get();

        $rangeInterest = (int) $rangeCredits->sum(fn ($c) => max(0, $c->total_amount - $c->amount));

        // Serie diaria de interés de créditos otorgados (rellena días vacíos)
        $creditsByDate = $rangeCredits->groupBy(fn ($c) => Carbon::parse($c->created_at)->toDateString());
        $creditsDaily = [];
        $cursor = $from->copy()->startOfDay();
        while ($cursor->lte($to)) {
            $key = $cursor->toDateString();
            $group = $creditsByDate->get($key, collect());

            $creditsDaily[] = [
                'date' => $key,
                'interest' => (int) $group->sum(fn ($c) => max(0, $c->total_amount - $c->amount)),
                'capital' => (int) $group->sum('amount'),
                'count' => $group->count(),
            ];
            $cursor->addDay();
        }

        // Listado de créditos otorgados en el rango
        $creditsList = $rangeCredits->map(function ($c) {
            $client = $c->client;

            return [
                'id' => $c->id,
                'client' => $client ? trim("{$client->name} {$client->last_name}") : 'Sin cliente',
                'product' => $c->installmentType?->name ?? '—',
                'capital' => (int) $c->amount,
                'total_amount' => (int) $c->total_amount,
                'interest' => (int) max(0, $c->total_amount - $c->amount),
                'created_at' => Carbon::parse($c->created_at)->toDateString(),
            ];
        })->values();

        return $this->successResponse([
            'range' => [
                'from' => $from->toDateString(),
                'to' => $to->toDateString(),
            ],
            'daily' => $daily,
            'by_product' => $byProduct,
            'today' => [
                'interest' => $todayInterest,
                'capital' => $todayCapital,
                'installments' => $todayInstallmentsCount,
                'avg_interest_per_installment' => $todayInstallmentsCount > 0
                    ? (int) round($todayInterest / $todayInstallmentsCount)
                    : 0,
            ],
            'today_installments' => $todayList,
            'month' => [
                'interest' => $monthInterest,
                'capital' => $monthCapital,
                'margin' => $margin,
                'daily_average' => $dailyAverage,
                'projection' => $projection,
                'cumulative' => $monthCumulative,
            ],
            'comparison' => [
                'yesterday_interest' => $yesterdayInterest,
                'last_month_interest' => $lastMonthInterest,
            ],
            'total_interest' => $totalInterest,

            // Ganancia por crédito otorgado (lógica: interés completo por fecha de creación)
            'credits' => [
                'today_interest' => $creditsTodayInterest,
                'today_count' => $creditsTodayCount,
                'month_interest' => $creditsMonthInterest,
                'month_count' => $creditsMonthCount,
                'last_month_interest' => $creditsLastMonthInterest,
                'total_interest' => $creditsTotalInterest,
                'range_interest' => $rangeInterest,
                'range_count' => $rangeCredits->count(),
                'daily' => $creditsDaily,
                'list' => $creditsList,
            ],
        ]);
    }

    /**
     * Interés correspondiente a un monto pagado según la composición del crédito.
     */
    private function interestPortion(int $amount, ?Credit $credit): int
    {
        if (! $credit || $credit->total_amount <= 0) {
            return 0;
        }

        $ratio = ($credit->total_amount - $credit->amount) / $credit->total_amount;

        return (int) round($amount * $ratio);
    }

    /**
     * Suma de interés y capital de una colección de pagos.
     *
     * @return array{0:int,1:int} [interés, capital]
     */
    private function sumInterestCapital(Collection $payments): array
    {
        $interest = 0;
        $capital = 0;

        foreach ($payments as $payment) {
            $i = $this->interestPortion($payment->amount, $payment->creditInstallment?->credit);
            $interest += $i;
            $capital += $payment->amount - $i;
        }

        return [$interest, $capital];
    }

    private function interestForDate(Carbon $date): int
    {
        $payments = Payment::with('creditInstallment.credit')
            ->whereDate('payment_date', $date->toDateString())
            ->get();

        return $this->sumInterestCapital($payments)[0];
    }

    /**
     * Serie diaria continua (rellena días sin pagos con cero).
     */
    private function buildDailySeries(Collection $payments, Carbon $from, Carbon $to): array
    {
        $grouped = $payments->groupBy(fn ($p) => Carbon::parse($p->payment_date)->toDateString());

        $series = [];
        $cursor = $from->copy()->startOfDay();

        while ($cursor->lte($to)) {
            $key = $cursor->toDateString();
            $dayPayments = $grouped->get($key, collect());
            [$interest, $capital] = $this->sumInterestCapital($dayPayments);

            $series[] = [
                'date' => $key,
                'interest' => $interest,
                'capital' => $capital,
                'installments' => $dayPayments->pluck('credit_installment_id')->unique()->count(),
            ];

            $cursor->addDay();
        }

        return $series;
    }

    /**
     * Acumulado de interés por día.
     */
    private function buildCumulative(Collection $payments, Carbon $from, Carbon $to): array
    {
        $grouped = $payments->groupBy(fn ($p) => Carbon::parse($p->payment_date)->toDateString());

        $series = [];
        $cursor = $from->copy()->startOfDay();
        $acc = 0;

        while ($cursor->lte($to)) {
            $key = $cursor->toDateString();
            $acc += $this->sumInterestCapital($grouped->get($key, collect()))[0];

            $series[] = [
                'date' => $key,
                'interest' => $acc,
            ];

            $cursor->addDay();
        }

        return $series;
    }

    /**
     * Interés ganado agrupado por tipo de producto (tipo de cuota).
     */
    private function buildByProduct(Collection $payments): array
    {
        return $payments
            ->groupBy(fn ($p) => $p->creditInstallment?->credit?->installmentType?->name ?? 'Sin tipo')
            ->map(function (Collection $group, string $name) {
                return [
                    'name' => $name,
                    'interest' => $this->sumInterestCapital($group)[0],
                ];
            })
            ->values()
            ->all();
    }
}
