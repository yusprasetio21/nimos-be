<?php

declare(strict_types=1);

namespace App\Domains\UnitType\Http\Controllers\Lists;

use App\Domains\UnitType\Http\Resources\SamplingStrategyResource;
use App\Domains\UnitType\Models\SamplingStrategy\SamplingStrategy;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * @group SamplingStrategy List
 *
 * APIs for viewing sampling_strategies list
 *
 * @unauthenticated
 */
class SamplingStrategyListController extends Controller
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

        $query = SamplingStrategy::all();
        if ($lang !== false && ($lang == 'id' || $lang == 'en')) {
            return response()->json(
                /** @var string $lang */
                $query->map(function ($item) use ($lang) {
                    /** @var SamplingStrategy $strategy */
                    $strategy = $item;

                    return [
                        'id' => $strategy->id,
                        'notation' => $strategy->notation,
                        'name' => $strategy->getTranslation('name', $lang) != null ? $strategy->getTranslation('name', $lang) : $strategy->name,
                        'description' => $strategy->getTranslation('description', $lang) != null ? $strategy->getTranslation('description', $lang) : $strategy->description,
                        'created_at' => $strategy->created_at,
                        'updated_at' => $strategy->updated_at,
                    ];
                })
            );
        }
        $result = SamplingStrategyResource::collection($query);

        return response()->json($result);
    }
}
