<?php

namespace App\Observers;

use App\Models\CashBox;
use App\Models\CashBoxChange;
use Illuminate\Support\Facades\Auth;

class CashBoxObserver
{
    public function created(CashBox $cashBox): void
    {
        $newBalance = (int) $cashBox->current_balance;

        CashBoxChange::create([
            'cash_box_id' => $cashBox->id,
            'user_id' => Auth::id(),
            'event' => 'created',
            'previous_balance' => null,
            'new_balance' => $newBalance,
            'delta' => $newBalance,
            'direction' => $this->resolveDirection($newBalance),
            'changed_fields' => array_keys($cashBox->getAttributes()),
            'old_values' => null,
            'new_values' => $cashBox->getAttributes(),
        ]);
    }

    public function updated(CashBox $cashBox): void
    {
        $changes = $cashBox->getChanges();

        if (empty($changes)) {
            return;
        }

        $original = collect(array_keys($changes))
            ->mapWithKeys(fn ($key) => [$key => $cashBox->getOriginal($key)])
            ->all();

        $previousBalance = array_key_exists('current_balance', $original)
            ? (int) $original['current_balance']
            : (int) $cashBox->current_balance;

        $newBalance = (int) $cashBox->current_balance;
        $delta = $newBalance - $previousBalance;

        CashBoxChange::create([
            'cash_box_id' => $cashBox->id,
            'user_id' => Auth::id(),
            'event' => 'updated',
            'previous_balance' => $previousBalance,
            'new_balance' => $newBalance,
            'delta' => $delta,
            'direction' => $this->resolveDirection($delta),
            'changed_fields' => array_keys($changes),
            'old_values' => $original,
            'new_values' => $changes,
        ]);
    }

    public function deleted(CashBox $cashBox): void
    {
        $previousBalance = (int) $cashBox->current_balance;

        CashBoxChange::create([
            'cash_box_id' => $cashBox->id,
            'user_id' => Auth::id(),
            'event' => 'deleted',
            'previous_balance' => $previousBalance,
            'new_balance' => null,
            'delta' => -$previousBalance,
            'direction' => $this->resolveDirection(-$previousBalance),
            'changed_fields' => array_keys($cashBox->getAttributes()),
            'old_values' => $cashBox->getAttributes(),
            'new_values' => null,
        ]);
    }

    private function resolveDirection(int $delta): string
    {
        return match (true) {
            $delta > 0 => 'increase',
            $delta < 0 => 'decrease',
            default => 'none',
        };
    }
}
