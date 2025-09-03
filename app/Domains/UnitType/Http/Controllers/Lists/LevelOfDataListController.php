<?php

declare(strict_types=1);

namespace App\Domains\UnitType\Http\Controllers\Lists;

use App\Domains\UnitType\Http\Resources\LevelOfDataResource;
use App\Domains\UnitType\Models\LevelOfData\LevelOfData;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\QueryBuilder;

/**
 * @group LevelOfData List
 *
 * APIs for viewing level_of_data list
 *
 * @unauthenticated
 */
class LevelOfDataListController extends Controller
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

        $query = QueryBuilder::for(LevelOfData::class)
            ->allowedFilters([
                'notation',
                'name',
                'description',
                AllowedFilter::exact('lang')->ignore('id', 'en'),
            ])
            ->allowedFields([
                'id', 'notation', 'name', 'description', 'created_at', 'updated_at',
            ])
            ->get();
        if ($lang !== false && ($lang == 'id' || $lang == 'en')) {
            return response()->json(
                /** @var string $lang */
                $query->map(function ($item) use ($lang) {
                    /** @var LevelOfData $levelData */
                    $levelData = $item;

                    return [
                        'id' => $levelData->id,
                        'notation' => $levelData->notation,
                        'name' => $levelData->getTranslation('name', $lang) != null ? $levelData->getTranslation('name', $lang) : $levelData->name,
                        'description' => $levelData->getTranslation('description', $lang) != null ? $levelData->getTranslation('description', $lang) : $levelData->description,
                        'created_at' => $levelData->created_at,
                        'updated_at' => $levelData->updated_at,
                    ];
                })
            );
        }
        $result = LevelOfDataResource::collection($query);

        return response()->json($result);
    }
}
