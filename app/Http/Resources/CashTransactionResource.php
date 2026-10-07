<?php

namespace App\Http\Resources;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CashTransactionResource extends JsonResource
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
            'user' => $this->user,
            'type' => $this->type,
            'concept' => $this->concept,
            'amount' => $this->amount,
            'description' => $this->description,

            'transaction_date' => optional($this->transaction_date)
                ?->clone()
                ->timezone('-03:00')
                ->format('d/m/Y H:i:s'),
        ];
    }
}
