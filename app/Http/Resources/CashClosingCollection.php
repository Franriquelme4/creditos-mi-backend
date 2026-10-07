<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceCollection;

class CashClosingCollection extends ResourceCollection
{
    /**
     * Transform the resource collection into an array.
     *
     * @return array<int|string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'data' => $this->collection->map(function ($cashClosing) {
                return new CashClosingResource($cashClosing);
            }),
        ];
    }

    /**
     * Get additional data that should be returned with the resource array.
     *
     * @return array<string, mixed>
     */
    public function with(Request $request): array
    {
        return [
            'meta' => [
                'total_closings' => $this->collection->count(),
                'total_income' => $this->collection->sum('total_income'),
                'total_expense' => $this->collection->sum('total_expense'),
                'filters_applied' => $request->only(['cash_box_id', 'status', 'start_date', 'end_date']),
            ],
        ];
    }
}
