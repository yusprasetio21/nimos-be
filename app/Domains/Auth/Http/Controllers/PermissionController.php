<?php

declare(strict_types=1);

namespace App\Domains\Auth\Http\Controllers;

use App\Domains\Auth\Http\Requests\Permission\StorePermissionRequest;
use App\Domains\Auth\Http\Requests\Permission\UpdatePermissionRequest;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Spatie\Permission\Models\Permission;
use Spatie\QueryBuilder\QueryBuilder;

/**
 * @group Permission management
 *
 * APIs for managing permissions
 */
class PermissionController extends Controller
{
    /**
     * Create the controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->authorizeResource(Permission::class, 'permission');
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function index(): JsonResponse
    {
        $permissions = QueryBuilder::for(Permission::class)
            ->allowedFields('id', 'name', 'created_at', 'updated_at', 'roles.id', 'roles.name')
            ->allowedFilters(['name'])
            ->allowedSorts(['id', 'name', 'created_at', 'roles.id'])
            ->allowedIncludes(['roles'])
            ->jsonPaginate();

        return response()->json($permissions);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \App\Domains\Auth\Http\Requests\Permission\StorePermissionRequest  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(StorePermissionRequest $request): JsonResponse
    {
        $validated = $request->validated();

        $permission = Permission::create([
            'name' => $validated['name'],
        ]);

        if (isset($validated['roles'])) {
            $permission->syncRoles($validated['roles']);
        }

        return response()->json($permission, 201);
    }

    /**
     * Display the specified resource.
     *
     * @param  \Spatie\Permission\Models\Permission  $permission
     * @return \Illuminate\Http\JsonResponse
     */
    public function show(Permission $permission): JsonResponse
    {
        return response()->json($permission);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \App\Domains\Auth\Http\Requests\Permission\UpdatePermissionRequest  $request
     * @param  \Spatie\Permission\Models\Permission  $permission
     * @return \Illuminate\Http\JsonResponse
     */
    public function update(UpdatePermissionRequest $request, Permission $permission): JsonResponse
    {
        $validated = $request->validated();
        $permission->update([
            'name' => $validated['name'],
        ]);

        if (isset($validated['roles'])) {
            $permission->syncRoles($validated['roles']);
        }

        return response()->json($permission);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \Spatie\Permission\Models\Permission  $permission
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy(Permission $permission): JsonResponse
    {
        return response()->json($permission->delete(), 204);
    }
}
