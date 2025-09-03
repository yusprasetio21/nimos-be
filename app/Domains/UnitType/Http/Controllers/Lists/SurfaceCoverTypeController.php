<?php

declare(strict_types=1);

namespace App\Domains\UnitType\Http\Controllers\Lists;

use App\Domains\UnitType\Http\Resources\SurfaceCoverTypeResource;
use App\Domains\UnitType\Models\SurfaceCoverType\SurfaceCoverType;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\QueryBuilder;

/**
 * @group SurfaceCoverType List
 *
 * APIs for viewing surface_cover_types list
 *
 * @unauthenticated
 */
class SurfaceCoverTypeController extends Controller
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

        $query = QueryBuilder::for(SurfaceCoverType::class)
            ->allowedFilters([
                AllowedFilter::exact('id'),
                'notation',
                'name',
                'description',
                AllowedFilter::exact('type'),
                AllowedFilter::exact('lang')->ignore('id', 'en'),
            ])
            ->allowedFields([
                'id', 'notation', 'name', 'description', 'type', 'created_at', 'updated_at',
            ])
            ->allowedIncludes([
                'surfaceCoverClassification',
            ])
            ->get();

        if ($lang !== false && ($lang == 'id' || $lang == 'en')) {
            return response()->json(
                /** @var string $lang */
                $query->map(function ($item) use ($lang) {
                    /** @var SurfaceCoverType $surfaceCoverType */
                    $surfaceCoverType = $item;

                    return [
                        'id' => $surfaceCoverType->id,
                        'notation' => $surfaceCoverType->notation,
                        'name' => $surfaceCoverType->getTranslation('name', $lang) != null ? $surfaceCoverType->getTranslation('name', $lang) : $surfaceCoverType->name,
                        'description' => $surfaceCoverType->getTranslation('description', $lang) != null ? $surfaceCoverType->getTranslation('description', $lang) : $surfaceCoverType->description,
                        // 'created_at' => $usageType->created_at,
                        // 'updated_at' => $usageType->updated_at,
                    ];
                })
            );
        }

        return response()->json(SurfaceCoverTypeResource::collection($query));

        // return response()->json($query);
    }
}
