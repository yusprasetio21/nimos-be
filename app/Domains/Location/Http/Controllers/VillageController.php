<?php

declare(strict_types=1);

namespace App\Domains\Location\Http\Controllers;

use App\Domains\Location\Http\Requests\Village\StoreVillageRequest;
use App\Domains\Location\Http\Requests\Village\UpdateVillageRequest;
use App\Domains\Location\Models\Village\Village;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\QueryBuilder;

/**
 * @group Village Management
 *
 * APIs for managing villages
 */
class VillageController extends Controller
{
    /**
     * Create the controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->authorizeResource(Village::class, 'village');
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function index(): JsonResponse
    {
        $villages = QueryBuilder::for(Village::class)
            ->allowedFilters([
                'name',
                AllowedFilter::exact('district_id'),
            ])
            ->allowedFields([
                'id',
                'name',
                'district_id',
                'created_at',
                'updated_at',
            ])
            ->allowedIncludes([
                'city',
            ])
            ->get();
        // $villages = Village::with('district')->get();

        return response()->json($villages);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \App\Domains\Location\Http\Requests\Village\StoreVillageRequest  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(StoreVillageRequest $request): JsonResponse
    {
        $validated = $request->validated();
        $village = Village::create($validated);

        return response()->json($village, 201);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Domains\Location\Models\Village\Village  $village
     * @return \Illuminate\Http\JsonResponse
     */
    public function show(Village $village): JsonResponse
    {
        return response()->json($village);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \App\Domains\Location\Http\Requests\Village\UpdateVillageRequest  $request
     * @param  \App\Domains\Location\Models\Village\Village  $village
     * @return \Illuminate\Http\JsonResponse
     */
    public function update(UpdateVillageRequest $request, Village $village): JsonResponse
    {
        $validated = $request->validated();
        $village->update($validated);

        return response()->json($village);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Domains\Location\Models\Village\Village  $village
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy(Village $village): JsonResponse
    {
        return response()->json($village->delete(), 204);
    }
}
