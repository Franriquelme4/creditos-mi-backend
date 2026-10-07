<?php

namespace App\Http\Controllers;

use App\Http\Requests\IndexRequest;
use Illuminate\Http\Request;
use App\Traits\ApiGeneralResponser;
use App\Traits\Indexable;
use App\Models\CashTransaction;
use App\Http\Resources\CashTransactionCollection;
use Illuminate\Support\Arr;

class CashTransactionController extends Controller
{
    use ApiGeneralResponser, Indexable;


    public function getModel()
    {
        return CashTransaction::class;
    }

    public function getResourceCollection()
    {
        return CashTransactionCollection::class;
    }

    public function index(IndexRequest $request)
    {

        $transactionFilter = $request->filters['transaction_date'] ?? null;

        $concept = ['payment', 'credit_disbursement', 'adjustment', 'withdrawal', 'deposit', 'other', 'salary_movement'];



        $query = CashTransaction::with(['user', 'cashBox']);
        $query->whereIn('concept', $concept);

        if ($transactionFilter) {
            $startDate = $transactionFilter . ' 00:00:00';
            $endDate   = $transactionFilter . ' 23:59:59';
            $query->whereBetween('transaction_date', [$startDate, $endDate]);

            $filters = (array) $request->input('filters', []);

            // eliminar la clave sin tocar propiedades sobrecargadas
            Arr::forget($filters, 'transaction_date');

            // escribir de vuelta al request
            $request->merge(['filters' => $filters]);
        }

        // return $query->get();

        info($request);

        return $this->indexGeneric($request, $query);
    }
}
