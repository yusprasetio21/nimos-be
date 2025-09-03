<?php

declare(strict_types=1);

namespace App\Domains\UnitType\Http\Controllers\Lists;

use App\Domains\UnitType\Http\Resources\StationLocalTypeResource;
use App\Domains\UnitType\Models\StationLocalType\StationLocalType;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * @group StationLocalType List
 *
 * APIs for viewing clim_zone_types list
 *
 * @unauthenticated
 */
class StationLocalTypeController extends Controller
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

        $query = StationLocalType::all();

        if ($lang !== false && ($lang == 'id' || $lang == 'en')) {
            return response()->json(
                /** @var string $lang */
                $query->map(function ($item) use ($lang) {
                    /** @var StationLocalType $StationLocalType */
                    $stationLocalType = $item;

                    return [
                        'id' => $stationLocalType->id,
                        'notation' => $stationLocalType->notation,
                        'name' => $stationLocalType->getTranslation('name', $lang) != null ? $stationLocalType->getTranslation('name', $lang) : $stationLocalType->name,
                        'description' => $stationLocalType->getTranslation('description', $lang) != null ? $stationLocalType->getTranslation('description', $lang) : $stationLocalType->description,
                        // 'created_at' => $usageType->created_at,
                        // 'updated_at' => $usageType->updated_at,
                    ];
                })
            );
        }

        return response()->json(StationLocalTypeResource::collection($query));

        // $query = StationLocalType::all();
        // $result = StationLocalTypeResource::collection($query);

        // return response()->json($result);
    }
}
