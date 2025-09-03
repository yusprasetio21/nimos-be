<?php

declare(strict_types=1);

namespace App\Domains\UnitType\Http\Controllers;

use App\Domains\UnitType\Http\Requests\StationType\StoreStationTypeRequest;
use App\Domains\UnitType\Http\Requests\StationType\UpdateStationTypeRequest;
use App\Domains\UnitType\Http\Resources\StationTypeResource;
use App\Domains\UnitType\Models\StationType\StationType;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\QueryBuilder;

/**
 * @group StationType Management
 *
 * APIs for managing station_types
 */
class StationTypeController extends Controller
{
    /**
     * Create the controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->authorizeResource(StationType::class, 'station_type');
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function index(Request $request): JsonResponse
    {
        /** @var array|null $queryFilter */
        $queryFilter = $request->query('filter');
        $lang = (gettype($queryFilter) === 'array' && array_key_exists('lang', $queryFilter)) ? $queryFilter['lang'] : false;

        $query = QueryBuilder::for(StationType::class)
            ->allowedFilters([
                'notation',
                'name',
                'description',
                AllowedFilter::exact('lang')->ignore('id', 'en'),
            ])
            ->allowedFields([
                'id', 'notation', 'name', 'description', 'created_at', 'updated_at',
            ])
            ->allowedIncludes([
                'notation',
            ])
            ->get();

        if ($lang !== false && ($lang == 'id' || $lang == 'en')) {
            return response()->json(
                /** @var string $lang */
                $query->map(function ($item) use ($lang) {
                    /** @var StationType $stationType */
                    $stationType = $item;

                    return [
                        'id' => $stationType->id,
                        'notation' => $stationType->notation,
                        'name' => $stationType->getTranslation('name', $lang) != null ? $stationType->getTranslation('name', $lang) : $stationType->name,
                        'description' => $stationType->getTranslation('description', $lang) != null ? $stationType->getTranslation('description', $lang) : $stationType->description,
                        // 'created_at' => $usageType->created_at,
                        // 'updated_at' => $usageType->updated_at,
                    ];
                })
            );
        }

        return response()->json(StationTypeResource::collection($query));

        // return response()->json($query);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \App\Domains\UnitType\Http\Requests\StationType\StoreStationTypeRequest  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(StoreStationTypeRequest $request): JsonResponse
    {
        $validated = $request->validated();
        $stationType = StationType::create($validated);

        return response()->json($stationType, 201);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Domains\UnitType\Models\StationType\StationType  $stationType
     * @return \Illuminate\Http\JsonResponse
     */
    public function show(StationType $stationType): JsonResponse
    {
        return response()->json($stationType);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \App\Domains\UnitType\Http\Requests\StationType\UpdateStationTypeRequest  $request
     * @param  \App\Domains\UnitType\Models\StationType\StationType  $stationType
     * @return \Illuminate\Http\JsonResponse
     */
    public function update(UpdateStationTypeRequest $request, StationType $stationType): JsonResponse
    {
        $validated = $request->validated();
        $stationType->update($validated);

        return response()->json($stationType);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Domains\UnitType\Models\StationType\StationType  $stationType
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy(StationType $stationType): JsonResponse
    {
        $stationType->delete();

        return response()->json(null, 204);
    }
}
