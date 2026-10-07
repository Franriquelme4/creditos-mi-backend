<?php

namespace App\Console\Commands;

use App\Enum\StatusEnum;
use App\Models\CreditInstallment;
use App\Models\Status;
use Carbon\Carbon;
use Illuminate\Console\Command;

class UpdateOverdueInstallments extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'installments:update-overdue {--dry-run : Show what would be updated without making changes}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Update installments status to overdue when expiration date has passed';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('🔍 Buscando cuotas vencidas...');

        $isDryRun = $this->option('dry-run');

        // Obtener los status necesarios
        $pendingStatus = Status::where('slug', StatusEnum::PENDIENTE->value)->first();
        $overdueStatus = Status::where('slug', StatusEnum::VENCIDO->value)->first();

        if (!$pendingStatus || !$overdueStatus) {
            $this->error('❌ No se encontraron los status requeridos (pendiente/vencido)');
            return 1;
        }

        // Obtener cuotas pendientes que ya vencieron (incluyendo las de hoy y mañana)
        $overdueInstallments = CreditInstallment::with(['credit.client', 'status'])
            ->where('status_id', $pendingStatus->id)
            ->where('expiration_date', '<=', Carbon::today()->addDay())
            ->get();

        if ($overdueInstallments->isEmpty()) {
            $this->info('✅ No se encontraron cuotas vencidas para actualizar');
            return 0;
        }

        $this->info("📊 Se encontraron {$overdueInstallments->count()} cuotas vencidas (incluyendo las de hoy):");
        $this->newLine();

        // Mostrar tabla con las cuotas encontradas
        $tableData = [];
        $totalAmount = 0;

        foreach ($overdueInstallments as $installment) {
            $expirationDate = Carbon::parse($installment->expiration_date);
            $today = Carbon::today();

            if ($expirationDate->isToday()) {
                $daysOverdue = 'Hoy';
            } else {
                $daysOverdue = $expirationDate->diffInDays($today);
            }

            $totalAmount += $installment->amount;

            $tableData[] = [
                'ID' => $installment->id,
                'Crédito' => $installment->credit_id,
                'Cliente' => $installment->credit->client->full_name ?? 'N/A',
                'Nº Cuota' => $installment->number,
                'Monto' => 'Gs ' . number_format($installment->amount, 0, ',', '.'),
                'Vencimiento' => $installment->expiration_date->format('d/m/Y'),
                'Días Vencido' => $daysOverdue,
            ];
        }

        $this->table(
            ['ID', 'Crédito', 'Cliente', 'Nº Cuota', 'Monto', 'Vencimiento', 'Días Vencido'],
            $tableData
        );

        $this->newLine();
        $this->info("💰 Monto total vencido: Gs " . number_format($totalAmount, 0, ',', '.'));
        $this->newLine();

        if ($isDryRun) {
            $this->warn('🔍 MODO DRY-RUN: No se realizarán cambios');
            $this->info('Para aplicar los cambios, ejecuta el comando sin la opción --dry-run');
            return 0;
        }



        // Actualizar las cuotas
        $this->info('🔄 Actualizando cuotas...');
        $progressBar = $this->output->createProgressBar($overdueInstallments->count());
        $progressBar->start();

        $updatedCount = 0;
        $errors = [];

        foreach ($overdueInstallments as $installment) {
            try {
                $installment->update([
                    'status_id' => $overdueStatus->id
                ]);
                $updatedCount++;
            } catch (\Exception $e) {
                $errors[] = [
                    'installment_id' => $installment->id,
                    'error' => $e->getMessage()
                ];
            }
            $progressBar->advance();
        }

        $progressBar->finish();
        $this->newLine(2);

        // Mostrar resultados
        if ($updatedCount > 0) {
            $this->info("✅ Se actualizaron exitosamente {$updatedCount} cuotas");
        }

        if (!empty($errors)) {
            $this->error("❌ Errores en " . count($errors) . " cuotas:");
            foreach ($errors as $error) {
                $this->error("  - Cuota ID {$error['installment_id']}: {$error['error']}");
            }
        }

        // Resumen final
        $this->newLine();
        $this->info('📈 Resumen de la operación:');
        $this->line("  • Cuotas encontradas: {$overdueInstallments->count()}");
        $this->line("  • Cuotas actualizadas: {$updatedCount}");
        $this->line("  • Errores: " . count($errors));
        $this->line("  • Monto total procesado: Gs " . number_format($totalAmount, 0, ',', '.'));

        return 0;
    }
}
