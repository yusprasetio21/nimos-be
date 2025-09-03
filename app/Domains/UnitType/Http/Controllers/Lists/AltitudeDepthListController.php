<?php

declare(strict_types=1);

namespace App\Domains\UnitType\Http\Controllers\Lists;

use App\Domains\UnitType\Http\Resources\AltitudeDepthResource;
use App\Domains\UnitType\Models\AltitudeDepth\AltitudeDepth;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * @group AltitudeDepth List
 *
 * APIs for viewing altitude_depths list
 *
 * @unauthenticated
 */
class AltitudeDepthListController extends Controller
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

        $query = AltitudeDepth::all();

        if ($lang !== false && ($lang == 'id' || $lang == 'en')) {
            return response()->json(
                /** @var string $lang */
                $query->map(function ($item) use ($lang) {
                    /** @var AltitudeDepth $AltitudeDepth */
                    $altitudeDepth = $item;

                    return [
                        'id' => $altitudeDepth->id,
                        'notation' => $altitudeDepth->notation,
                        'name' => $altitudeDepth->getTranslation('name', $lang) != null ? $altitudeDepth->getTranslation('name', $lang) : $altitudeDepth->name,
                        'description' => $altitudeDepth->getTranslation('description', $lang) != null ? $altitudeDepth->getTranslation('description', $lang) : $altitudeDepth->description,
                        'created_at' => $altitudeDepth->created_at,
                        'updated_at' => $altitudeDepth->updated_at,
                    ];
                })
            );
        }

        $result = AltitudeDepthResource::collection($query);

        return response()->json($result);
    }
}
