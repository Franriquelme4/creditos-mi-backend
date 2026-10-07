<?php

namespace App\Http\Controllers;

use App\Models\Status;
use App\Traits\Indexable;
use Illuminate\Http\Request;
use App\Traits\ApiGeneralResponser;
use App\Http\Resources\StatusResource;
use App\Http\Resources\StatusCollection;
use App\Http\Requests\RoleIndexRequest;
use App\Http\Requests\StatusStoreRequest;
use App\Http\Requests\StatusUpdateRequest;

class StatusController extends Controller
{
    use ApiGeneralResponser, Indexable;

    public function getModel()
    {
        return Status::class;
    }

    public function getResourceCollection()
    {
        return StatusCollection::class;
    }

    /**
     * Display a listing of the resource.
     */
    public function index(RoleIndexRequest $request)
    {
        $query = Status::query();
        return $this->indexGeneric($request, $query);
    }

    /**
     * Display the specified resource.
     */
    public function show(Status $status)
    {
        return new StatusResource($status);
    }

    public function store(StatusStoreRequest $request)
    {
        $status = Status::create($request->validated());
        return new StatusResource($status);
    }

    public function update(Status $status, StatusUpdateRequest $request)
    {
        $status->update($request->validated());
        return new StatusResource($status);
    }

    public function destroy(Status $status)
    {
        $status->delete();
        return response()->json(['message' => 'Status deleted successfully']);
    }
}
