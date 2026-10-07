<?php

namespace App\Http\Controllers;

use App\Enum\StatusEnum;
use App\Models\User;
use App\Traits\Indexable;
use Illuminate\Http\Request;
use App\Traits\ApiGeneralResponser;
use App\Http\Resources\UserResource;
use App\Http\Resources\UserCollection;
use App\Http\Requests\RoleIndexRequest;
use App\Http\Requests\UserStoreRequest;
use App\Http\Requests\UserUpdateRequest;
use App\Models\CashBox;
use App\Models\CashClosing;
use App\Models\Person;
use App\Models\Role;
use App\Models\Status;
use Spatie\Permission\Contracts\Role as ContractsRole;

class UserController extends Controller
{

    use ApiGeneralResponser, Indexable;


    public function getModel()
    {
        return User::class;
    }

    public function getResourceCollection()
    {
        return UserCollection::class;
    }

    /**
     * Display a listing of the resource.
     */
    public function index(RoleIndexRequest $request)
    {

        $query = User::query();

        return $this->indexGeneric($request, $query);
    }

    /**
     * Display the specified resource.
     */
    public function show(User $user)
    {
        return new UserResource($user);
    }

    public function store(UserStoreRequest $request)
    {
        $validated = $request->validated();

        $person = Person::create([
            'name' => $validated['name'],
            'last_name' => $validated['last_name'],
            'document' => $validated['document'],
            'phone' => $validated['phone'],
            'address' => $validated['address'] ?? null,
            'city' => $validated['city'] ?? null,
            'email' => $validated['email'],
        ]);
        $user = User::create([
            'name' => $validated['name'] . ' ' . $validated['last_name'],
            'username' => $validated['document'],
            'person_id' => $person->id,
            'email' => $validated['email'],
            'password' => $validated['password'],
        ]);
        $user->syncRoles($validated['roles']);

        // verificar si ya existe una caja cobranza
        $cashBox = CashBox::where('name', 'CAJA_COBRANZA')->where('user_id', $user->id)->first();
        if (!$cashBox) {
            $cashBoxNew = CashBox::create([
                'user_id' => $user->id,
                'name' => 'CAJA_COBRANZA',
                'slug' => 'CAJA_COBRANZA_' . $user->id,
                'description' => 'Caja Cobranza del usuario ' . $user->name,
                'initial_balance' => 0,
                'current_balance' => 0,
            ]);

            CashClosing::create([
                'cash_box_id' => $cashBoxNew->id,
                'user_id' => $user->id,
                'status_id' => Status::where('slug', StatusEnum::ABIERTO->value)->first()->id,
                'opening_date' => now(),
                'closing_date' => null,
            ]);
        }

        return new UserResource($user);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UserUpdateRequest $request, User $user)
    {
        $validated = $request->validated();
        $user->syncRoles($validated['roles']);
        $user->person->update([
            'name' => $validated['name'],
            'last_name' => $validated['last_name'],
            'document' => $validated['document'],
            'phone' => $validated['phone'],
            'address' => $validated['address'] ?? null,
            'city' => $validated['city'] ?? null,
            'email' => $validated['email'],
        ]);
        $user->update([
            'name' => $validated['name'] . ' ' . $validated['last_name'],
            'username' => $validated['document'],
            'email' => $validated['email'],
        ]);


        // si viene el password, actualizarlo
        if (isset($validated['password']) && $validated['password']) {
            $user->password = bcrypt($validated['password']);
        }


        $user->save();

        $cashBox = CashBox::where('name', 'CAJA_COBRANZA')->where('user_id', $user->id)->first();
        if (!$cashBox) {
            $cashBoxNew = CashBox::create([
                'user_id' => $user->id,
                'name' => 'CAJA_COBRANZA',
                'slug' => 'CAJA_COBRANZA_' . $user->id,
                'description' => 'Caja Cobranza del usuario ' . $user->name,
                'initial_balance' => 0,
                'current_balance' => 0,
            ]);

            CashClosing::create([
                'cash_box_id' => $cashBoxNew->id,
                'user_id' => $user->id,
                'status_id' => Status::where('slug', StatusEnum::ABIERTO->value)->first()->id,
                'opening_date' => now(),
                'closing_date' => null,
            ]);
        }

        return  new UserResource($user);
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $user)
    {
        $user->delete();
        return response()->json(['message' => 'Eliminado con exito'], 200);
    }

    public function getUsersByRoleName(Request $request)
    {
        $request->validate([
            'role_name' => 'required|string|exists:roles,name'
        ]);

        $users = User::with(['person', 'roles'])
            ->whereHas('roles', function ($query) use ($request) {
                $query->where('name', $request->role_name);
            })
            ->get();

        return $this->successResponse(UserResource::collection($users));
    }
}
