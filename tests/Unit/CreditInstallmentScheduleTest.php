<?php

namespace Tests\Unit;

use App\Helpers\CreditInstallmentHelper;
use Carbon\Carbon;
use PHPUnit\Framework\TestCase;

class CreditInstallmentScheduleTest extends TestCase
{
    public function test_cuota_unica_mensual_vence_a_un_mes(): void
    {
        $due = CreditInstallmentHelper::dueDate(Carbon::parse('2026-03-10'), 1, 30);

        $this->assertSame('2026-04-10', $due->toDateString());
    }

    public function test_mensual_usa_mes_calendario_y_no_desborda_fin_de_mes(): void
    {
        $start = Carbon::parse('2026-01-31');

        $this->assertSame('2026-02-28', CreditInstallmentHelper::dueDate($start, 1, 30)->toDateString());
        $this->assertSame('2026-03-31', CreditInstallmentHelper::dueDate($start, 2, 30)->toDateString());
    }

    public function test_mensual_no_acumula_corrimiento_a_los_12_meses(): void
    {
        $due = CreditInstallmentHelper::dueDate(Carbon::parse('2026-03-10'), 12, 30);

        $this->assertSame('2027-03-10', $due->toDateString());
    }

    public function test_quincenal_cuenta_dias_corridos(): void
    {
        $start = Carbon::parse('2026-03-10');

        $this->assertSame('2026-03-25', CreditInstallmentHelper::dueDate($start, 1, 15)->toDateString());
        $this->assertSame('2026-04-09', CreditInstallmentHelper::dueDate($start, 2, 15)->toDateString());
    }

    public function test_no_muta_la_fecha_de_inicio(): void
    {
        $start = Carbon::parse('2026-03-10');
        CreditInstallmentHelper::dueDate($start, 5, 30);

        $this->assertSame('2026-03-10', $start->toDateString());
    }
}
