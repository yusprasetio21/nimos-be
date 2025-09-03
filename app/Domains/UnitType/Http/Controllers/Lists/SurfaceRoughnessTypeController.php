<?php

declare(strict_types=1);

namespace App\Domains\UnitType\Http\Controllers\Lists;

use App\Domains\UnitType\Http\Resources\SurfaceRoughnessTypeResource;
use App\Domains\UnitType\Models\SurfaceRoughnessType\SurfaceRoughnessType;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\QueryBuilder;

/**
 * @group SurfaceRoughnessType List
 *
 * APIs for viewing surface_roughness_types list
 *
 * @unauthenticated
 */
class SurfaceRoughnessTypeController extends Controller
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

        $query = QueryBuilder::for(SurfaceRoughnessType::class)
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
                    /** @var SurfaceRoughnessType $surfaceRoughnessType */
                    $surfaceRoughnessType = $item;

                    return [
                        'id' => $surfaceRoughnessType->id,
                        'notation' => $surfaceRoughnessType->notation,
                        'name' => $surfaceRoughnessType->getTranslation('name', $lang) != null ? $surfaceRoughnessType->getTranslation('name', $lang) : $surfaceRoughnessType->name,
                        'description' => $surfaceRoughnessType->getTranslation('description', $lang) != null ? $surfaceRoughnessType->getTranslation('description', $lang) : $surfaceRoughnessType->description,
                        'created_at' => $surfaceRoughnessType->created_at,
                        'updated_at' => $surfaceRoughnessType->updated_at,
                    ];
                })
            );
        }

        $result = SurfaceRoughnessTypeResource::collection($query);

        return response()->json($result);
    }
}
