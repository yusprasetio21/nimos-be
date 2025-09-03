<?php

declare(strict_types=1);

namespace App\Domains\UnitType\Http\Controllers\Lists;

use App\Domains\UnitType\Http\Resources\GeopositioningMethodResource;
use App\Domains\UnitType\Models\GeopositioningMethod\GeopositioningMethod;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\QueryBuilder;

/**
 * @group GeopositioningMethod List
 *
 * APIs for viewing geopositioning_methods list
 *
 * @unauthenticated
 */
class GeopositioningMethodListController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function __invoke(Request $request): JsonResponse
    {
        /** @var array|null $queryFilter */
        $queryFilter = $request->query('filter');
        $lang = (gettype($queryFilter) === 'array' && array_key_exists('lang', $queryFilter)) ? $queryFilter['lang'] : false;

        $query = QueryBuilder::for(GeopositioningMethod::class)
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
                    /** @var GeopositioningMethod $geopositioningMethod */
                    $geopositioningMethod = $item;

                    return [
                        'id' => $geopositioningMethod->id,
                        'notation' => $geopositioningMethod->notation,
                        'name' => $geopositioningMethod->getTranslation('name', $lang) != null ? $geopositioningMethod->getTranslation('name', $lang) : $geopositioningMethod->name,
                        'description' => $geopositioningMethod->getTranslation('description', $lang) != null ? $geopositioningMethod->getTranslation('description', $lang) : $geopositioningMethod->description,
                        'created_at' => $geopositioningMethod->created_at,
                        'updated_at' => $geopositioningMethod->updated_at,
                    ];
                })
            );
        }
        $result = GeopositioningMethodResource::collection($query);

        return response()->json($result);
    }
}
