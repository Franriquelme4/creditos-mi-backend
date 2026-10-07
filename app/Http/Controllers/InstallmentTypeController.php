<?php

namespace App\Http\Controllers;

use App\Models\InstallmentType;
use App\Traits\Indexable;
use Illuminate\Http\Request;
use App\Traits\ApiGeneralResponser;
use App\Http\Resources\InstallmentTypeResource;
use App\Http\Resources\InstallmentTypeCollection;
use App\Http\Requests\RoleIndexRequest;
use App\Http\Requests\InstallmentTypeStoreRequest;
use App\Http\Requests\InstallmentTypeUpdateRequest;

class InstallmentTypeController extends Controller
{
    use ApiGeneralResponser, Indexable;

    public function getModel()
    {
        return InstallmentType::class;
    }

    public function getResourceCollection()
    {
        return InstallmentTypeCollection::class;
    }

    /**
     * Display a listing of the resource.
     */
    public function index(RoleIndexRequest $request)
    {
        $query = InstallmentType::query();
        return $this->indexGeneric($request, $query);
    }

    /**
     * Display the specified resource.
     */
    public function show(InstallmentType $installmentType)
    {
        return new InstallmentTypeResource($installmentType);
    }

    public function store(InstallmentTypeStoreRequest $request)
    {
        $installmentType = InstallmentType::create($request->validated());
        return new InstallmentTypeResource($installmentType);
    }

    public function update(InstallmentType $installmentType, InstallmentTypeUpdateRequest $request)
    {
        $installmentType->update($request->validated());
        return new InstallmentTypeResource($installmentType);
    }

    public function destroy(InstallmentType $installmentType)
    {
        $installmentType->delete();
        return response()->json(['message' => 'Installment Type deleted successfully']);
    }
}
