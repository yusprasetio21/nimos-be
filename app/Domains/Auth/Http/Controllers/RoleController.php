<?php

declare(strict_types=1);

namespace App\Domains\Auth\Http\Controllers;

use App\Domains\Auth\Http\Requests\Roles\StoreRoleRequest;
use App\Domains\Auth\Http\Requests\Roles\UpdateRoleRequest;
use App\Domains\Auth\Models\Role\Role;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\AllowedInclude;
use Spatie\QueryBuilder\QueryBuilder;

/**
 * @group Role management
 *
 * APIs for managing roles
 */
class RoleController extends Controller
{
    /**
     * Create the controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->authorizeResource(Role::class, 'role');
    }

    /**
     * Display a listing of the resource.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function index(Request $request): JsonResponse
    {
        $roles = QueryBuilder::for(Role::class)
            ->allowedFilters([
                'name',
                AllowedFilter::scope('ofCurrentRole')->default($request->user()?->roles()->first()),
            ])
            ->allowedSorts(['id', 'name', 'created_at', 'permission.id'])
            ->allowedFields(['id', 'name', 'created_at', 'updated_at', 'permission.id', 'permission.name'])
            ->allowedIncludes([
                'permissions',
                AllowedInclude::count('usersCount'),
            ])
            ->jsonPaginate();

        return response()->json($roles);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \App\Domains\Auth\Http\Requests\Roles\StoreRoleRequest  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(StoreRoleRequest $request): JsonResponse
    {
        $validated = $request->validated();
        $role = Role::create($validated['role']);
        $role->syncPermissions($validated['permissions']);

        return response()->json($role, 201);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Domains\Auth\Models\Role\Role  $role
     * @return \Illuminate\Http\JsonResponse
     */
    public function show(Role $role): JsonResponse
    {
        return response()->json($role);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \App\Domains\Auth\Http\Requests\Roles\UpdateRoleRequest  $request
     * @param  \App\Domains\Auth\Models\Role\Role  $role
     * @return \Illuminate\Http\JsonResponse
     */
    public function update(UpdateRoleRequest $request, Role $role): JsonResponse
    {
        $validated = $request->validated();
        $role->update($validated['role']);
        $role->syncPermissions($validated['permissions']);

        return response()->json($role);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Domains\Auth\Models\Role\Role  $role
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy(Role $role): JsonResponse
    {
        return response()->json($role->delete(), 204);
    }
}
