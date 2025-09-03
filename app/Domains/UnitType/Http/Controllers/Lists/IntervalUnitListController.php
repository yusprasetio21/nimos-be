<?php

declare(strict_types=1);

namespace App\Domains\UnitType\Http\Controllers\Lists;

use App\Domains\UnitType\Http\Resources\IntervalUnitResource;
use App\Domains\UnitType\Models\IntervalUnit\IntervalUnit;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * @group IntervalUnit List
 *
 * APIs for viewing interval_units list
 *
 * @unauthenticated
 */
class IntervalUnitListController extends Controller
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

        $query = IntervalUnit::all();
        if ($lang !== false && ($lang == 'id' || $lang == 'en')) {
            return response()->json(
                /** @var string $lang */
                $query->map(function ($item) use ($lang) {
                    /** @var IntervalUnit $intervalUnit */
                    $intervalUnit = $item;

                    return [
                        'id' => $intervalUnit->id,
                        'value' => $intervalUnit->value,
                        'description' => $intervalUnit->getTranslation('description', $lang) != null ? $intervalUnit->getTranslation('description', $lang) : $intervalUnit->description,
                        'created_at' => $intervalUnit->created_at,
                        'updated_at' => $intervalUnit->updated_at,
                    ];
                })
            );
        }
        $result = IntervalUnitResource::collection($query);

        return response()->json($result);
    }
}
