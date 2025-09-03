<?php

declare(strict_types=1);

namespace App\Domains\Location\Http\Controllers;

use App\Domains\Location\Http\Requests\City\StoreCityRequest;
use App\Domains\Location\Http\Requests\City\UpdateCityRequest;
use App\Domains\Location\Models\City\City;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\QueryBuilder;

/**
 * @group City Management
 *
 * APIs for managing cities
 */
class CityController extends Controller
{
    /**
     * Create the controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->authorizeResource(City::class, 'city');
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function index(): JsonResponse
    {
        $cities = QueryBuilder::for(City::class)
            ->allowedFilters([
                AllowedFilter::exact('province_id'),
                'name',
                'districts.name',
            ])
            ->allowedIncludes([
                'province',
                'districts',
                // 'districts.villages',
            ])
            ->get();

        return response()->json($cities);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \App\Domains\Location\Http\Requests\City\StoreCityRequest  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(StoreCityRequest $request): JsonResponse
    {
        $validated = $request->validated();
        $city = City::create($validated);

        return response()->json($city, 201);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Domains\Location\Models\City\City  $city
     * @return \Illuminate\Http\JsonResponse
     */
    public function show(City $city): JsonResponse
    {
        return response()->json($city);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \App\Domains\Location\Http\Requests\City\UpdateCityRequest  $request
     * @param  \App\Domains\Location\Models\City\City  $city
     * @return \Illuminate\Http\JsonResponse
     */
    public function update(UpdateCityRequest $request, City $city): JsonResponse
    {
        $validated = $request->validated();
        $city->update($validated);

        return response()->json($city);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Domains\Location\Models\City\City  $city
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy(City $city): JsonResponse
    {
        return response()->json($city->delete(), 204);
    }
}
