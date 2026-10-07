<?php

namespace App\Helpers;

use App\Models\Credit;
use App\Models\CreditInstallment as CreditInstallmentModel;
use App\Enum\PlansTypeEnum;
use App\Enum\StatusEnum;
use App\Models\Status;
use App\Models\Holiday;
use Carbon\Carbon;

class CreditInstallmentHelper
{

    public function createCreditInstallments(Credit $credit)
    {
        // Obtener el plan de cuotas y tipo de cuota
        $installmentPlan = $credit->installmentPlan;
        $installmentType = $credit->installmentType;

        // Obtener la fecha de inicio
        $startDate = Carbon::parse($credit->start_date);

        // Determinar el tipo de plan basado en el slug del installment_type
        $planType = $installmentType->slug;

        if ($planType === PlansTypeEnum::DIARIO->value) {
            $this->createDailyInstallments($credit, $installmentPlan, $startDate);
        } elseif ($planType === PlansTypeEnum::SEMANAL->value) {
            $this->createWeeklyInstallments($credit, $installmentPlan, $startDate);
        } else {
            $this->createIntervalInstallments($credit, $installmentPlan, $startDate, $installmentType);
        }
    }

    /**
     * Vencimiento de la cuota N contando desde la fecha de inicio, sin acumular corrimiento.
     * Los múltiplos de 30 días se cuentan como meses calendario: 31/01 + 1 mes cae 28/02, no 02/03.
     * No contempla domingos ni feriados: eso lo corrige quien la llama.
     */
    public static function dueDate(Carbon $startDate, int $number, int $intervalDays): Carbon
    {
        $months = $intervalDays % 30 === 0 ? intdiv($intervalDays, 30) : 0;

        return $months > 0
            ? $startDate->copy()->addMonthsNoOverflow($months * $number)
            : $startDate->copy()->addDays($intervalDays * $number);
    }

    /**
     * Crear cuotas por intervalo fijo: quincenal, mensual y cualquier tipo nuevo.
     * La cuota N vence a N intervalos de la fecha de inicio (la 1 no vence el mismo día del desembolso).
     * ponytail: se maneja por interval_days, no por slug; un tipo nuevo funciona sin tocar este archivo.
     */
    private function createIntervalInstallments(Credit $credit, $installmentPlan, Carbon $startDate, $installmentType)
    {
        $installmentAmount = $installmentPlan->installment_amount;
        $totalInstallments = $installmentPlan->installment_count;
        $adjustment = $installmentPlan->adjustment ?? 0;
        $intervalDays = $installmentType->interval_days ?: 30;

        $pendiente = Status::where('slug', StatusEnum::PENDIENTE->value)->first()->id;
        $vencido = Status::where('slug', StatusEnum::VENCIDO->value)->first()->id;

        $dueDate = $startDate->copy();

        for ($i = 1; $i <= $totalInstallments; $i++) {
            $dueDate = self::dueDate($startDate, $i, $intervalDays);

            // Si cae domingo o feriado, corre al siguiente día hábil
            while ($dueDate->isSunday() || Holiday::isHoliday($dueDate)) {
                $dueDate->addDay();
            }

            // El ajuste va sumado a la última cuota: el total del crédito ya lo incluye
            $amount = $i === $totalInstallments ? $installmentAmount + $adjustment : $installmentAmount;

            CreditInstallmentModel::create([
                'credit_id' => $credit->id,
                'status_id' => $dueDate->isBefore(now()->subDay()) ? $vencido : $pendiente,
                'amount' => $amount,
                'paid_amount' => 0,
                'expiration_date' => $dueDate->copy(),
                'number' => $i,
            ]);
        }

        $credit->update([
            'end_date' => $dueDate,
        ]);
    }

    /**
     * Crear cuotas diarias evitando domingos
     */
    private function createDailyInstallments(Credit $credit, $installmentPlan, Carbon $startDate)
    {
        $installmentAmount = $installmentPlan->installment_amount;
        $totalInstallments = $installmentPlan->installment_count; // 44 cuotas
        $currentDate = $startDate->copy();

        for ($i = 1; $i <= $totalInstallments; $i++) {
            // Si es domingo o feriado, mover al siguiente día hábil
            while ($currentDate->dayOfWeek === Carbon::SUNDAY || Holiday::isHoliday($currentDate)) {
                $currentDate->addDay();
            }

            // verificar si la fecha es del dia anterior , colocar ya como vencida
            if ($currentDate->isBefore(now()->subDay())) {
                $status = Status::where('slug', StatusEnum::VENCIDO->value)->first()->id;
            } else {
                $status = Status::where('slug', StatusEnum::PENDIENTE->value)->first()->id;
            }

            CreditInstallmentModel::create([
                'credit_id' => $credit->id,
                'status_id' => $status,
                'amount' => $installmentAmount,
                'paid_amount' => 0,
                'expiration_date' => $currentDate->copy(),
                'number' => $i,
            ]);

            // Avanzar al siguiente día
            $currentDate->addDay();
        }

        $credit->update([
            'end_date' => $currentDate->copy(),
        ]);
        $credit->save();
    }

    /**
     * Crear cuotas semanales evitando domingos
     */
    private function createWeeklyInstallments(Credit $credit, $installmentPlan, Carbon $startDate)
    {
        $installmentAmount = $installmentPlan->installment_amount;
        $totalInstallments = $installmentPlan->installment_count; // 7 cuotas
        $adjustment = $installmentPlan->adjustment; // Monto de ajuste
        $currentDate = $startDate->copy();
        $baseDate = $startDate->copy();


        // por ejemplo si el dia es

        // Crear las 7 cuotas semanales
    for ($i = 1; $i <= $totalInstallments; $i++) {

        $adjustedDate = $baseDate->copy();

        // Ajustar solo para la fecha de vencimiento
        while ($adjustedDate->isSunday() || Holiday::isHoliday($adjustedDate)) {
            $adjustedDate->addDay();
        }

        // Verificar estado
        if ($adjustedDate->isBefore(now()->subDay())) {
            $status = Status::where('slug', StatusEnum::VENCIDO->value)->first()->id;
        } else {
            $status = Status::where('slug', StatusEnum::PENDIENTE->value)->first()->id;
        }

        CreditInstallmentModel::create([
            'credit_id' => $credit->id,
            'status_id' => $status,
            'amount' => $installmentAmount,
            'paid_amount' => 0,
            'expiration_date' => $adjustedDate,
            'number' => $i,
        ]);

        // Avanzar SIEMPRE desde la fecha original
        $baseDate->addWeek();
    }

        // Crear la cuota adicional de ajuste para completar los 44 días
        // Calcular la fecha de la cuota de ajuste (debe ser después de las 7 cuotas semanales)
        $adjustmentDate = $startDate->copy()->addDays(44); // 7 semanas = 42 días + 2 dias habiles para alcanzar 44 dias
        // Si la fecha de ajuste cae en domingo, mover al lunes
        if ($adjustmentDate->dayOfWeek === Carbon::SUNDAY) {
            $adjustmentDate->addDay();
        }

        // Crear la cuota de ajuste solo si hay un monto de ajuste
        if ($adjustment > 0) {
            CreditInstallmentModel::create([
                'credit_id' => $credit->id,
                'status_id' => Status::where('slug', StatusEnum::PENDIENTE->value)->first()->id,
                'amount' => $adjustment,
                'paid_amount' => 0,
                'expiration_date' => $adjustmentDate,
                'number' => $totalInstallments + 1, // Cuota 8
            ]);
        }
        $credit->update([
            'end_date' => $adjustmentDate,
        ]);
        $credit->save();
    }


}
