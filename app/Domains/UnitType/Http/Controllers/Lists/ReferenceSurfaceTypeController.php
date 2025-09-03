<?php

declare(strict_types=1);

namespace App\Domains\UnitType\Http\Controllers\Lists;

use App\Domains\UnitType\Http\Resources\ReferenceSurfaceTypeResource;
use App\Domains\UnitType\Models\ReferenceSurfaceType\ReferenceSurfaceType;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * @group ReferenceSurfaceType List
 *
 * APIs for viewing clim_zone_types list
 *
 * @unauthenticated
 */
class ReferenceSurfaceTypeController extends Controller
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

        $query = ReferenceSurfaceType::all();
        if ($lang !== false && ($lang == 'id' || $lang == 'en')) {
            return response()->json(
                /** @var string $lang */
                $query->map(function ($item) use ($lang) {
                    /** @var ReferenceSurfaceType $reference */
                    $reference = $item;

                    return [
                        'id' => $reference->id,
                        'notation' => $reference->notation,
                        'name' => $reference->getTranslation('name', $lang) != null ? $reference->getTranslation('name', $lang) : $reference->name,
                        'description' => $reference->getTranslation('description', $lang) != null ? $reference->getTranslation('description', $lang) : $reference->description,
                        'created_at' => $reference->created_at,
                        'updated_at' => $reference->updated_at,
                    ];
                })
            );
        }
        $result = ReferenceSurfaceTypeResource::collection($query);

        return response()->json($result);
    }
}
