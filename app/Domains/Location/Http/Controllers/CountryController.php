<?php

declare(strict_types=1);

namespace App\Domains\Location\Http\Controllers;

use App\Domains\Location\Http\Requests\Country\StoreCountryRequest;
use App\Domains\Location\Http\Requests\Country\UpdateCountryRequest;
use App\Domains\Location\Models\Country\Country;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Spatie\QueryBuilder\QueryBuilder;

/**
 * @group Country Management
 *
 * APIs for managing countries
 */
class CountryController extends Controller
{
    /**
     * Create the controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->authorizeResource(Country::class, 'country');
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function index(): JsonResponse
    {
        $countries = QueryBuilder::for(Country::class)
            ->allowedFilters([
                'name',
            ])
            ->allowedFields([
                'id',
                'iso',
                'name',
                'nicename',
                'nicename_id',
                'iso3',
                'numcode',
                'phonecode',
            ])
            ->allowedIncludes([
                'id',
                'name',
            ])
            ->get();

        return response()->json($countries);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \App\Domains\Location\Http\Requests\Country\StoreCountryRequest  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(StoreCountryRequest $request): JsonResponse
    {
        $validated = $request->validated();
        $country = Country::create($validated);

        return response()->json($country, 201);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Domains\Location\Models\Country\Country  $country
     * @return \Illuminate\Http\JsonResponse
     */
    public function show(Country $country): JsonResponse
    {
        return response()->json($country);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \App\Domains\Location\Http\Requests\Country\UpdateCountryRequest  $request
     * @param  \App\Domains\Location\Models\Country\Country  $country
     * @return \Illuminate\Http\JsonResponse
     */
    public function update(UpdateCountryRequest $request, Country $country): JsonResponse
    {
        $validated = $request->validated();
        $country->update($validated);

        return response()->json($country);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Domains\Location\Models\Country\Country  $country
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy(Country $country): JsonResponse
    {
        return response()->json($country->delete(), 204);
    }
}
