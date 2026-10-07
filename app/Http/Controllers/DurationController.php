<?php

namespace App\Http\Controllers;

use App\Models\Duration;
use App\Traits\Indexable;
use Illuminate\Http\Request;
use App\Traits\ApiGeneralResponser;
use App\Http\Resources\DurationResource;
use App\Http\Resources\DurationCollection;
use App\Http\Requests\RoleIndexRequest;
use App\Http\Requests\DurationStoreRequest;
use App\Http\Requests\DurationUpdateRequest;

class DurationController extends Controller
{
    use ApiGeneralResponser, Indexable;

    public function getModel()
    {
        return Duration::class;
    }

    public function getResourceCollection()
    {
        return DurationCollection::class;
    }

    /**
     * Display a listing of the resource.
     */
    public function index(RoleIndexRequest $request)
    {
        $query = Duration::query();
        return $this->indexGeneric($request, $query);
    }

    /**
     * Display the specified resource.
     */
    public function show(Duration $duration)
    {
        return new DurationResource($duration);
    }

    public function store(DurationStoreRequest $request)
    {
        $duration = Duration::create($request->validated());
        return new DurationResource($duration);
    }

    public function update(Duration $duration, DurationUpdateRequest $request)
    {
        $duration->update($request->validated());
        return new DurationResource($duration);
    }

    public function destroy(Duration $duration)
    {
        $duration->delete();
        return response()->json(['message' => 'Duration deleted successfully']);
    }
}
