<?php

declare(strict_types=1);

namespace App\Domains\UnitType\Http\Controllers\Lists;

use App\Domains\UnitType\Http\Resources\ClimateZoneResource;
use App\Domains\UnitType\Models\ClimateZone\ClimateZone;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * @group ClimateZone List
 *
 * APIs for viewing clim_zone_types list
 *
 * @unauthenticated
 */
class ClimateZoneListController extends Controller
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

        $query = ClimateZone::all();

        if ($lang !== false && ($lang == 'id' || $lang == 'en')) {
            return response()->json(
                /** @var string $lang */
                $query->map(function ($item) use ($lang) {
                    /** @var ClimateZone $ClimateZone */
                    $climateZone = $item;

                    return [
                        'id' => $climateZone->id,
                        'notation' => $climateZone->notation,
                        'name' => $climateZone->getTranslation('name', $lang) != null ? $climateZone->getTranslation('name', $lang) : $climateZone->name,
                        'description' => $climateZone->getTranslation('description', $lang) != null ? $climateZone->getTranslation('description', $lang) : $climateZone->description,
                    ];
                })
            );
        }

        $result = ClimateZoneResource::collection($query);

        return response()->json($result);
    }
}
