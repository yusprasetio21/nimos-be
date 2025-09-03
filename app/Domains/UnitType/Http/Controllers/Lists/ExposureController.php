<?php

declare(strict_types=1);

namespace App\Domains\UnitType\Http\Controllers\Lists;

use App\Domains\UnitType\Http\Resources\ExposureResource;
use App\Domains\UnitType\Models\Exposure\Exposure;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * @group Exposure List
 *
 * APIs for viewing clim_zone_types list
 *
 * @unauthenticated
 */
class ExposureController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function __invoke(Request $request): JsonResponse
    {
        $queryFilter = $request->query('filter');
        $lang = (gettype($queryFilter) === 'array' && array_key_exists('lang', $queryFilter)) ? $queryFilter['lang'] : false;

        $query = Exposure::all();
        if ($lang !== false && ($lang == 'id' || $lang == 'en')) {
            return response()->json(
                /** @var string $lang */
                $query->map(function ($item) use ($lang) {
                    /** @var Exposure $exposure */
                    $exposure = $item;

                    return [
                        'id' => $exposure->id,
                        'notation' => $exposure->notation,
                        'name' => $exposure->getTranslation('name', $lang) != null ? $exposure->getTranslation('name', $lang) : $exposure->name,
                        'description' => $exposure->getTranslation('description', $lang) != null ? $exposure->getTranslation('description', $lang) : $exposure->description,
                        'created_at' => $exposure->created_at,
                        'updated_at' => $exposure->updated_at,
                    ];
                })
            );
        }
        $result = ExposureResource::collection($query);

        return response()->json($result);
    }
}
