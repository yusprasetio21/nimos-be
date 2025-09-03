<?php

declare(strict_types=1);

namespace App\Domains\UnitType\Http\Controllers\Lists;

use App\Domains\UnitType\Http\Resources\InstrumentModelResource;
use App\Domains\UnitType\Models\InstrumentModel\InstrumentModel;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\QueryBuilder;

/**
 * @group InstrumentModel List
 *
 * APIs for viewing instrument_models list
 *
 * @unauthenticated
 */
class InstrumentModelListController extends Controller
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

        $query = QueryBuilder::for(InstrumentModel::class)
            ->allowedFields([
                'id',
                'name',
                'notation',
                'description',
            ])
            ->allowedFilters([
                'name', 'notation', 'description',
                AllowedFilter::exact('id'),
                AllowedFilter::exact('manufacturers.id'),
                AllowedFilter::exact('lang')->ignore('id', 'en'),
            ])
            ->allowedIncludes([
                'manufacturers',
            ])
            ->get();
        if ($lang !== false && ($lang == 'id' || $lang == 'en')) {
            return response()->json(
                /** @var string $lang */
                $query->map(function ($item) use ($lang) {
                    /** @var InstrumentModel $instrumentModel */
                    $instrumentModel = $item;

                    return [
                        'id' => $instrumentModel->id,
                        'notation' => $instrumentModel->notation,
                        'name' => $instrumentModel->getTranslation('name', $lang) != null ? $instrumentModel->getTranslation('name', $lang) : $instrumentModel->name,
                        'description' => $instrumentModel->getTranslation('description', $lang) != null ? $instrumentModel->getTranslation('description', $lang) : $instrumentModel->description,
                        'created_at' => $instrumentModel->created_at,
                        'updated_at' => $instrumentModel->updated_at,
                    ];
                })
            );
        }
        $result = InstrumentModelResource::collection($query);

        return response()->json($result);
    }
}
