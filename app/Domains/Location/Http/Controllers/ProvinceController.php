<?php

declare(strict_types=1);

namespace App\Domains\Location\Http\Controllers;

use App\Domains\Location\Http\Requests\Province\StoreProvinceRequest;
use App\Domains\Location\Http\Requests\Province\UpdateProvinceRequest;
use App\Domains\Location\Models\Province\Province;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\QueryBuilder;

/**
 * @group Province Management
 *
 * APIs for managing provinces
 */
class ProvinceController extends Controller
{
    /**
     * Create the controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->authorizeResource(Province::class, 'province');
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function index(): JsonResponse
    {
        $provinces = QueryBuilder::for(Province::class)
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
        // $provinces = Province::with('cities')->get();

        return response()->json($provinces);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \App\Domains\Location\Http\Requests\Province\StoreProvinceRequest  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(StoreProvinceRequest $request): JsonResponse
    {
        $validated = $request->validated();
        $province = Province::create($validated);

        return response()->json($province, 201);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Domains\Location\Models\Province\Province  $province
     * @return \Illuminate\Http\JsonResponse
     */
    public function show(Province $province): JsonResponse
    {
        return response()->json($province);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \App\Domains\Location\Http\Requests\Province\UpdateProvinceRequest  $request
     * @param  \App\Domains\Location\Models\Province\Province  $province
     * @return \Illuminate\Http\JsonResponse
     */
    public function update(UpdateProvinceRequest $request, Province $province): JsonResponse
    {
        $validated = $request->validated();
        $province->update($validated);

        return response()->json($province);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Domains\Location\Models\Province\Province  $province
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy(Province $province): JsonResponse
    {
        return response()->json($province->delete(), 204);
    }
}
