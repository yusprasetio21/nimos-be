<?php

declare(strict_types=1);

namespace App\Domains\UnitType\Http\Controllers\Lists;

use App\Domains\UnitType\Http\Resources\SurfaceCoverClassificationResource;
use App\Domains\UnitType\Models\SurfaceCoverClassification\SurfaceCoverClassification;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\QueryBuilder;

/**
 * @group SurfaceCoverClassification List
 *
 * APIs for viewing surface_cover_classifications list
 *
 * @unauthenticated
 */
class SurfaceCoverClassificationController extends Controller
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

        $query = QueryBuilder::for(SurfaceCoverClassification::class)
            ->allowedFilters([
                AllowedFilter::exact('id'),
                'notation',
                'name',
                'description',
                AllowedFilter::exact('surfaceCoverTypes.id'),
                AllowedFilter::exact('lang')->ignore('id', 'en'),
            ])
            ->allowedFields([
                'id', 'notation', 'name', 'description', 'created_at', 'updated_at',
            ])
            ->allowedIncludes([
                'surfaceCoverTypes',
            ])
            ->get();

        if ($lang !== false && ($lang == 'id' || $lang == 'en')) {
            return response()->json(
                /** @var string $lang */
                $query->map(function ($item) use ($lang) {
                    /** @var SurfaceCoverClassification $surfaceCoverClassification */
                    $surfaceCoverClassification = $item;

                    return [
                        'id' => $surfaceCoverClassification->id,
                        'notation' => $surfaceCoverClassification->notation,
                        'name' => $surfaceCoverClassification->getTranslation('name', $lang) != null ? $surfaceCoverClassification->getTranslation('name', $lang) : $surfaceCoverClassification->name,
                        'description' => $surfaceCoverClassification->getTranslation('description', $lang) != null ? $surfaceCoverClassification->getTranslation('description', $lang) : $surfaceCoverClassification->description,
                        // 'created_at' => $usageType->created_at,
                        // 'updated_at' => $usageType->updated_at,
                    ];
                })
            );
        }

        return response()->json(SurfaceCoverClassificationResource::collection($query));

        // return response()->json($query);
    }
}
