<?php

declare(strict_types=1);

namespace App\Domains\UnitType\Http\Controllers\Lists;

use App\Domains\UnitType\Http\Resources\GeometryResource;
use App\Domains\UnitType\Models\Geometry\Geometry;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * @group Geometry List
 *
 * APIs for viewing geometry_types list
 *
 * @unauthenticated
 */
class GeometryController extends Controller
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

        $query = Geometry::all();
        if ($lang !== false && ($lang == 'id' || $lang == 'en')) {
            return response()->json(
                /** @var string $lang */
                $query->map(function ($item) use ($lang) {
                    /** @var Geometry $geometry */
                    $geometry = $item;

                    return [
                        'id' => $geometry->id,
                        'notation' => $geometry->notation,
                        'name' => $geometry->getTranslation('name', $lang) != null ? $geometry->getTranslation('name', $lang) : $geometry->name,
                        'description' => $geometry->getTranslation('description', $lang) != null ? $geometry->getTranslation('description', $lang) : $geometry->description,
                        'created_at' => $geometry->created_at,
                        'updated_at' => $geometry->updated_at,
                    ];
                })
            );
        }

        $result = GeometryResource::collection($query);

        return response()->json($result);
    }
}
