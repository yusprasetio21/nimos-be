<?php

declare(strict_types=1);

namespace App\Domains\UnitType\Http\Controllers\Lists;

use App\Domains\UnitType\Http\Resources\FrequencyUnitResource;
use App\Domains\UnitType\Models\FrequencyUnit\FrequencyUnit;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * @group FrequencyUnit List
 *
 * APIs for viewing frequency_units list
 *
 * @unauthenticated
 */
class FrequencyUnitListController extends Controller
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

        $query = FrequencyUnit::all();
        if ($lang !== false && ($lang == 'id' || $lang == 'en')) {
            return response()->json(
                /** @var string $lang */
                $query->map(function ($item) use ($lang) {
                    /** @var FrequencyUnit $frequencyUnit */
                    $frequencyUnit = $item;

                    return [
                        'id' => $frequencyUnit->id,
                        'value' => $frequencyUnit->value,
                        'description' => $frequencyUnit->getTranslation('description', $lang) != null ? $frequencyUnit->getTranslation('description', $lang) : $frequencyUnit->description,
                        'created_at' => $frequencyUnit->created_at,
                        'updated_at' => $frequencyUnit->updated_at,
                    ];
                })
            );
        }
        $result = FrequencyUnitResource::collection($query);

        return response()->json($result);
    }
}
