<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CashClosingResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'cash_box_id' => $this->cash_box_id,
            'user_id' => $this->user_id,
            'opening_balance' => $this->opening_balance,
            'closing_balance' => $this->closing_balance,
            'total_income' => $this->total_income,
            'total_expense' => $this->total_expense,
            'final_balance' => $this->final_balance,
            'difference' => $this->difference,
            'opening_date' => $this->opening_date?->format('Y-m-d H:i:s'),
            'closing_date' => $this->closing_date?->format('Y-m-d H:i:s'),
            'notes' => $this->notes,
            'status' => $this->status,
            'status_spanish' => $this->status_in_spanish,
            'created_at' => $this->created_at?->format('Y-m-d H:i:s'),
            'updated_at' => $this->updated_at?->format('Y-m-d H:i:s'),

            // Relaciones cargadas condicionalmente
            'cash_box' => $this->whenLoaded('cashBox', function () {
                return [
                    'id' => $this->cashBox->id,
                    'name' => $this->cashBox->name,
                    'description' => $this->cashBox->description,
                    'slug' => $this->cashBox->slug,
                ];
            }),

            'user' => $this->whenLoaded('user', function () {
                return [
                    'id' => $this->user->id,
                    'name' => $this->user->name,
                    'email' => $this->user->email,
                ];
            }),

            'transactions' => $this->whenLoaded('transactions', function () {
                return $this->transactions->map(function ($transaction) {
                    return [
                        'id' => $transaction->id,
                        'type' => $transaction->type,
                        'type_spanish' => $transaction->type_in_spanish,
                        'concept' => $transaction->concept,
                        'concept_spanish' => $transaction->concept_in_spanish,
                        'amount' => $transaction->amount,
                        'description' => $transaction->description,
                        'transaction_date' => $transaction->transaction_date?->format('Y-m-d H:i:s'),
                    ];
                });
            }),

            'payments' => $this->whenLoaded('payments', function () {
                return $this->payments->map(function ($payment) {
                    return [
                        'id' => $payment->id,
                        'amount' => $payment->amount,
                        'payment_date' => $payment->payment_date?->format('Y-m-d H:i:s'),
                        'description' => $payment->description,
                        'credit_installment_id' => $payment->credit_installment_id,
                        'payment_type' => $payment->paymentType?->name,
                        'client' => $payment->creditInstallment?->credit?->client?->name,
                    ];
                });
            }),
        ];
    }
}
