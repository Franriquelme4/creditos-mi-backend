<?php

namespace App\Http\Controllers;

use App\Http\Requests\IndexRequest;
use App\Http\Resources\CreditInstallmentsCollection;
use App\Models\CreditInstallment;
use App\Traits\ApiGeneralResponser;
use App\Traits\Indexable;
use Illuminate\Http\Request;

class CreditInstallmentsController extends Controller
{
    use ApiGeneralResponser, Indexable;

    public function getModel()
    {
        return CreditInstallment::class;
    }

    public function getResourceCollection()
    {
        return CreditInstallmentsCollection::class;
    }

    public function index(IndexRequest $request)
    {
        $query = CreditInstallment::with(['status']);
        return $this->indexGeneric($request, $query);
    }
}
