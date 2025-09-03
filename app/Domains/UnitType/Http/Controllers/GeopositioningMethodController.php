<?php

declare(strict_types=1);

namespace App\Domains\UnitType\Http\Controllers;

use App\Domains\UnitType\Http\Requests\GeopositioningMethod\StoreGeopositioningMethodRequest;
use App\Domains\UnitType\Http\Requests\GeopositioningMethod\UpdateGeopositioningMethodRequest;
use App\Domains\UnitType\Models\GeopositioningMethod\GeopositioningMethod;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;

/**
 * @group GeopositioningMethod Management
 *
 * APIs for managing geopositioning_methods
 */
class GeopositioningMethodController extends Controller
{
    /**
     * Create the controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->authorizeResource(GeopositioningMethod::class, 'geopositioning_method');
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function index(): JsonResponse
    {
        return response()->json(GeopositioningMethod::all());
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \App\Domains\UnitType\Http\Requests\GeopositioningMethod\StoreGeopositioningMethodRequest  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(StoreGeopositioningMethodRequest $request): JsonResponse
    {
        $validated = $request->validated();
        $geopositioningMethod = GeopositioningMethod::create($validated);

        return response()->json($geopositioningMethod, 201);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Domains\UnitType\Models\GeopositioningMethod\GeopositioningMethod  $geopositioningMethod
     * @return \Illuminate\Http\JsonResponse
     */
    public function show(GeopositioningMethod $geopositioningMethod): JsonResponse
    {
        return response()->json($geopositioningMethod);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \App\Domains\UnitType\Http\Requests\GeopositioningMethod\UpdateGeopositioningMethodRequest  $request
     * @param  \App\Domains\UnitType\Models\GeopositioningMethod\GeopositioningMethod  $geopositioningMethod
     * @return \Illuminate\Http\JsonResponse
     */
    public function update(UpdateGeopositioningMethodRequest $request, GeopositioningMethod $geopositioningMethod): JsonResponse
    {
        $validated = $request->validated();
        $geopositioningMethod->update($validated);

        return response()->json($geopositioningMethod);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Domains\UnitType\Models\GeopositioningMethod\GeopositioningMethod  $geopositioningMethod
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy(GeopositioningMethod $geopositioningMethod): JsonResponse
    {
        $geopositioningMethod->delete();

        return response()->json(null, 204);
    }
}
