<?php

namespace App\Http\Controllers;

use App\Http\Requests\RoleIndexRequest;
use App\Http\Requests\SalaryStoreRequest;
use App\Http\Requests\SalaryUpdateRequest;
use App\Http\Resources\SalaryCollection;
use App\Http\Resources\SalaryResource;
use App\Models\Salary;
use App\Traits\ApiGeneralResponser;
use App\Traits\Indexable;

class SalaryController extends Controller
{
    use ApiGeneralResponser, Indexable;

    public function getModel()
    {
        return Salary::class;
    }

    public function getResourceCollection()
    {
        return SalaryCollection::class;
    }

    /**
     * Display a listing of the resource.
     */
    public function index(RoleIndexRequest $request)
    {
        $query = Salary::with(['user', 'salaryType']);

        $relationColumnMapping = [
            'user_name' => 'user.name',
        ];

        return $this->indexGeneric($request, $query, SalaryCollection::class, $relationColumnMapping);
    }

    /**
     * Display the specified resource.
     */
    public function show(Salary $salary)
    {
        return $this->successResponse(new SalaryResource($salary->load(['user', 'salaryType', 'movements'])));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(SalaryStoreRequest $request)
    {
        $validated = $request->validated();

        if (!isset($validated['pending_amount'])) {
            $validated['pending_amount'] = $validated['base_amount'];
        }

        $salary = Salary::create($validated);

        return $this->createdResponse(new SalaryResource($salary->load(['user', 'salaryType'])));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(SalaryUpdateRequest $request, Salary $salary)
    {
        $validated = $request->validated();

        $salary->update($validated);

        return $this->updatedResponse(new SalaryResource($salary->load(['user', 'salaryType', 'movements'])));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Salary $salary)
    {
        $salary->delete();

        return $this->deletedResponse();
    }
}

