<?php

declare(strict_types=1);

namespace App\Domains\Location\Http\Controllers;

use App\Domains\Location\Http\Requests\District\StoreDistrictRequest;
use App\Domains\Location\Http\Requests\District\UpdateDistrictRequest;
use App\Domains\Location\Models\District\District;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\QueryBuilder;

/**
 * @group District Management
 *
 * APIs for managing districts
 */
class DistrictController extends Controller
{
    /**
     * Create the controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->authorizeResource(District::class, 'district');
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function index(): JsonResponse
    {
        $districts = QueryBuilder::for(District::class)
            ->allowedFilters([
                'name',
                'city.name',
                'villages.name',
                AllowedFilter::exact('city.id'),
            ])
            ->allowedFields([
                'id', 'name', 'city_id', 'created_at', 'updated_at',
            ])
            ->allowedIncludes([
                'city',
            ])
            ->get();

        return response()->json($districts);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \App\Domains\Location\Http\Requests\District\StoreDistrictRequest  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(StoreDistrictRequest $request): JsonResponse
    {
        $validated = $request->validated();
        $district = District::create($validated);

        return response()->json($district, 201);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Domains\Location\Models\District\District  $district
     * @return \Illuminate\Http\JsonResponse
     */
    public function show(District $district): JsonResponse
    {
        return response()->json($district);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \App\Domains\Location\Http\Requests\District\UpdateDistrictRequest  $request
     * @param  \App\Domains\Location\Models\District\District  $district
     * @return \Illuminate\Http\JsonResponse
     */
    public function update(UpdateDistrictRequest $request, District $district): JsonResponse
    {
        $validated = $request->validated();
        $district->update($validated);

        return response()->json($district);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Domains\Location\Models\District\District  $district
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy(District $district): JsonResponse
    {
        return response()->json($district->delete(), 204);
    }
}
