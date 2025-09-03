<?php

declare(strict_types=1);

namespace App\Domains\UnitType\Http\Controllers\Lists;

use App\Domains\UnitType\Http\Resources\RelativeElevationResource;
use App\Domains\UnitType\Models\RelativeElevation\RelativeElevation;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * @group RelativeElevation List
 *
 * APIs for viewing clim_zone_types list
 *
 * @unauthenticated
 */
class RelativeElevationController extends Controller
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

        $query = RelativeElevation::all();

        if ($lang !== false && ($lang == 'id' || $lang == 'en')) {
            return response()->json(
                /** @var string $lang */
                $query->map(function ($item) use ($lang) {
                    /** @var RelativeElevation $RelativeElevation */
                    $relativeElevation = $item;

                    return [
                        'id' => $relativeElevation->id,
                        'notation' => $relativeElevation->notation,
                        'name' => $relativeElevation->getTranslation('name', $lang) != null ? $relativeElevation->getTranslation('name', $lang) : $relativeElevation->name,
                        'description' => $relativeElevation->getTranslation('description', $lang) != null ? $relativeElevation->getTranslation('description', $lang) : $relativeElevation->description,
                        'created_at' => $relativeElevation->created_at,
                        'updated_at' => $relativeElevation->updated_at,
                    ];
                })
            );
        }
        $result = RelativeElevationResource::collection($query);

        return response()->json($result);
    }
}
