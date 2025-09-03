<?php

declare(strict_types=1);

namespace App\Domains\UnitType\Http\Controllers;

use App\Domains\UnitType\Http\Requests\OperatingStatus\StoreOperatingStatusRequest;
use App\Domains\UnitType\Http\Requests\OperatingStatus\UpdateOperatingStatusRequest;
use App\Domains\UnitType\Models\OperatingStatus\OperatingStatus;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Spatie\QueryBuilder\QueryBuilder;

/**
 * @group OperatingStatus Management
 *
 * APIs for managing operating_statuses
 */
class OperatingStatusController extends Controller
{
    /**
     * Create the controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->authorizeResource(OperatingStatus::class, 'operating_status');
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function index(): JsonResponse
    {
        $operatingStatus = QueryBuilder::for(OperatingStatus::class)
            ->allowedFilters([
                'value',
                'description',
            ])
            ->allowedFields([
                'id', 'value', 'description', 'created_at', 'updated_at',
            ])
            ->allowedIncludes([
                'value',
            ])
            ->get();

        return response()->json($operatingStatus);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \App\Domains\UnitType\Http\Requests\OperatingStatus\StoreOperatingStatusRequest  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(StoreOperatingStatusRequest $request): JsonResponse
    {
        $validated = $request->validated();
        $operatingStatus = OperatingStatus::create($validated);

        return response()->json($operatingStatus, 201);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Domains\UnitType\Models\OperatingStatus\OperatingStatus  $operatingStatus
     * @return \Illuminate\Http\JsonResponse
     */
    public function show(OperatingStatus $operatingStatus): JsonResponse
    {
        return response()->json($operatingStatus);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \App\Domains\UnitType\Http\Requests\OperatingStatus\UpdateOperatingStatusRequest  $request
     * @param  \App\Domains\UnitType\Models\OperatingStatus\OperatingStatus  $operatingStatus
     * @return \Illuminate\Http\JsonResponse
     */
    public function update(UpdateOperatingStatusRequest $request, OperatingStatus $operatingStatus): JsonResponse
    {
        $validated = $request->validated();
        $operatingStatus->update($validated);

        return response()->json($operatingStatus);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Domains\UnitType\Models\OperatingStatus\OperatingStatus  $operatingStatus
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy(OperatingStatus $operatingStatus): JsonResponse
    {
        $operatingStatus->delete();

        return response()->json(null, 204);
    }
}
