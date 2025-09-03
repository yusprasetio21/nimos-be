<?php

declare(strict_types=1);

namespace App\Domains\UnitType\Http\Controllers\Lists;

use App\Domains\UnitType\Http\Resources\ManufacturerResource;
use App\Domains\UnitType\Models\Manufacturer\Manufacturer;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\QueryBuilder;

/**
 * @group Manufacturer List
 *
 * APIs for viewing manufacturers list
 *
 * @unauthenticated
 */
class ManufacturerListController extends Controller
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

        $query = QueryBuilder::for(Manufacturer::class)
            ->allowedFields([
                'id',
                'name',
                'notation',
                'description',
            ])
            ->allowedFilters([
                'name', 'notation', 'description',
                AllowedFilter::exact('id'),
                AllowedFilter::exact('instruments.id'),
                AllowedFilter::exact('instrumentModels.id'),
                AllowedFilter::exact('deployments.id'),
                AllowedFilter::exact('observations.id'),
                AllowedFilter::exact('stations.id'),
                AllowedFilter::exact('lang')->ignore('id', 'en'),
            ])
            ->allowedIncludes([
                'instruments',
                'instrumentModels',
                'deployments',
                'observations',
                'stations',
            ])
            ->get();
        if ($lang !== false && ($lang == 'id' || $lang == 'en')) {
            return response()->json(
                /** @var string $lang */
                $query->map(function ($item) use ($lang) {
                    /** @var Manufacturer $manufacturer */
                    $manufacturer = $item;

                    return [
                        'id' => $manufacturer->id,
                        'notation' => $manufacturer->notation,
                        'name' => $manufacturer->getTranslation('name', $lang) != null ? $manufacturer->getTranslation('name', $lang) : $manufacturer->name,
                        'description' => $manufacturer->getTranslation('description', $lang) != null ? $manufacturer->getTranslation('description', $lang) : $manufacturer->description,
                        'created_at' => $manufacturer->created_at,
                        'updated_at' => $manufacturer->updated_at,
                    ];
                })
            );
        }
        $result = ManufacturerResource::collection($query);

        return response()->json($result);
    }
}
