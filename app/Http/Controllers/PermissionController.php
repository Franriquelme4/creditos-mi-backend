<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Traits\Indexable;
use App\Models\Permission;
use App\Http\Resources\ModelCollection;
use App\Http\Resources\PermissionResource;
use App\Http\Resources\PermissionCollection;
use App\Http\Requests\IndexRequest;
use App\Traits\ApiGeneralResponser;


class PermissionController extends Controller
{
    use Indexable , ApiGeneralResponser;


    protected function getModel()
    {
        return Permission::class;
    }

    protected function getResourceCollection()
    {
        return PermissionCollection::class;
    }

    public function index(IndexRequest $request)
    {
        $query = Permission::query();
        return $this->indexGeneric($request, $query);
    }


    public function show(Permission $permission )
    {
        return $this->successResponse(new PermissionResource($permission));
    }

}
