<?php

namespace App\Http\Controllers;

use Spatie\Permission\Models\Role;
use Illuminate\Http\Request;
use App\Traits\ApiGeneralResponser;
use App\Traits\Indexable;
use App\Http\Resources\RoleResource;
use App\Http\Resources\RoleCollection;
use App\Http\Requests\RoleStoreRequest;
use App\Http\Requests\RoleUpdateRequest;
use App\Http\Requests\RoleIndexRequest;
use Illuminate\Support\Str;

class RoleController extends Controller
{
    use ApiGeneralResponser, Indexable;

    /**
     * Display a listing of the resource.
     */

     protected function getModel()
     {
         return Role::class;
     }

     protected function getResourceCollection()
     {
         return RoleCollection::class;
     }

    public function index(RoleIndexRequest $request)
    {
        $query = Role::query();
        return $this->indexGeneric($request, $query);
    }

    /**
     * Store a newly created resource in storage.
     */

    public function store(RoleStoreRequest $request)
    {
        $validated = $request->validated();

        $role = Role::create(
            [
                'full_name' => $validated['full_name'],
                'name' => Str::slug($validated['full_name'], '_'),
                'guard_name' => 'web'
             ]
            );

        if (isset($validated['permissions'])) {
            $role->syncPermissions($validated['permissions']);
        }

        return $this->createdResponse(new RoleResource($role));
    }

    /**
     * Display the specified resource.
     */
    public function show(Role $role)
    {
        if (!auth()->user()->can('roles.read')) {
            return $this->unauthorizedResponse();
        }
        return $this->successResponse(new RoleResource($role->load('permissions')));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(RoleUpdateRequest $request, Role $role)
    {
        $validated = $request->validated();
        $role->update($validated);
        if (isset($validated['permissions'])) {
            $role->syncPermissions($validated['permissions']);
            // event(new RoleUpdated($role));
        }
        return $this->successResponse(new RoleResource($role));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Role $role)
    {
        if (!auth()->user()->can('roles.delete')) {
            return $this->unauthorizedResponse();
        }
        $role->delete();
        return $this->successResponse();
    }
}
