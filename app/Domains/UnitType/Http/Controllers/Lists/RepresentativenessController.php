<?php

declare(strict_types=1);

namespace App\Domains\UnitType\Http\Controllers\Lists;

use App\Domains\UnitType\Http\Resources\RepresentativenessResource;
use App\Domains\UnitType\Models\Representativeness\Representativeness;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * @group Representativeness List
 *
 * APIs for viewing clim_zone_types list
 *
 * @unauthenticated
 */
class RepresentativenessController extends Controller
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

        $query = Representativeness::all();
        if ($lang !== false && ($lang == 'id' || $lang == 'en')) {
            return response()->json(
                /** @var string $lang */
                $query->map(function ($item) use ($lang) {
                    /** @var Representativeness $representativeness */
                    $representativeness = $item;

                    return [
                        'id' => $representativeness->id,
                        'notation' => $representativeness->notation,
                        'name' => $representativeness->getTranslation('name', $lang) != null ? $representativeness->getTranslation('name', $lang) : $representativeness->name,
                        'description' => $representativeness->getTranslation('description', $lang) != null ? $representativeness->getTranslation('description', $lang) : $representativeness->description,
                        'created_at' => $representativeness->created_at,
                        'updated_at' => $representativeness->updated_at,
                    ];
                })
            );
        }
        $result = RepresentativenessResource::collection($query);

        return response()->json($result);
    }
}
