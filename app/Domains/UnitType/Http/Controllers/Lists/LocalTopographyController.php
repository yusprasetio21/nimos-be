<?php

declare(strict_types=1);

namespace App\Domains\UnitType\Http\Controllers\Lists;

use App\Domains\UnitType\Http\Resources\LocalTopographyResource;
use App\Domains\UnitType\Models\LocalTopography\LocalTopography;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\QueryBuilder;

/**
 * @group LocalTopography List
 *
 * APIs for viewing local_topographies list
 *
 * @unauthenticated
 */
class LocalTopographyController extends Controller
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

        $query = QueryBuilder::for(LocalTopography::class)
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
                    /** @var LocalTopography $localTopography */
                    $localTopography = $item;

                    return [
                        'id' => $localTopography->id,
                        'notation' => $localTopography->notation,
                        'name' => $localTopography->getTranslation('name', $lang) != null ? $localTopography->getTranslation('name', $lang) : $localTopography->name,
                        'description' => $localTopography->getTranslation('description', $lang) != null ? $localTopography->getTranslation('description', $lang) : $localTopography->description,
                        'created_at' => $localTopography->created_at,
                        'updated_at' => $localTopography->updated_at,
                    ];
                })
            );
        }
        $result = LocalTopographyResource::collection($query);

        return response()->json($result);
    }
}
