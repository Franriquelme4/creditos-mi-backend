<?php

namespace App\Http\Controllers;

use App\Http\Requests\RoleIndexRequest;
use App\Http\Requests\SalaryTypeStoreRequest;
use App\Http\Requests\SalaryTypeUpdateRequest;
use App\Http\Resources\SalaryTypeCollection;
use App\Http\Resources\SalaryTypeResource;
use App\Models\SalaryType;
use App\Traits\ApiGeneralResponser;
use App\Traits\Indexable;

class SalaryTypeController extends Controller
{
    use ApiGeneralResponser, Indexable;

    public function getModel()
    {
        return SalaryType::class;
    }

    public function getResourceCollection()
    {
        return SalaryTypeCollection::class;
    }

    /**
     * Display a listing of the resource.
     */
    public function index(RoleIndexRequest $request)
    {
        $query = SalaryType::query();

        return $this->indexGeneric($request, $query);
    }

    /**
     * Display the specified resource.
     */
    public function show(SalaryType $salaryType)
    {
        return $this->successResponse(new SalaryTypeResource($salaryType));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(SalaryTypeStoreRequest $request)
    {
        $salaryType = SalaryType::create($request->validated());

        return $this->createdResponse(new SalaryTypeResource($salaryType));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(SalaryTypeUpdateRequest $request, SalaryType $salaryType)
    {
        $salaryType->update($request->validated());

        return $this->updatedResponse(new SalaryTypeResource($salaryType));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(SalaryType $salaryType)
    {
        $salaryType->delete();

        return $this->deletedResponse();
    }
}

