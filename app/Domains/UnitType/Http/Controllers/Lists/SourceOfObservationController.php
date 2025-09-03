<?php

declare(strict_types=1);

namespace App\Domains\UnitType\Http\Controllers\Lists;

use App\Domains\UnitType\Http\Resources\SourceOfObservationResource;
use App\Domains\UnitType\Models\SourceOfObservation\SourceOfObservation;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * @group SourceOfObservation List
 *
 * APIs for viewing clim_zone_types list
 *
 * @unauthenticated
 */
class SourceOfObservationController extends Controller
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

        $query = SourceOfObservation::all();
        if ($lang !== false && ($lang == 'id' || $lang == 'en')) {
            return response()->json(
                /** @var string $lang */
                $query->map(function ($item) use ($lang) {
                    /** @var SourceOfObservation $sourceObs */
                    $sourceObs = $item;

                    return [
                        'id' => $sourceObs->id,
                        'notation' => $sourceObs->notation,
                        'name' => $sourceObs->getTranslation('name', $lang) != null ? $sourceObs->getTranslation('name', $lang) : $sourceObs->name,
                        'description' => $sourceObs->getTranslation('description', $lang) != null ? $sourceObs->getTranslation('description', $lang) : $sourceObs->description,
                        'created_at' => $sourceObs->created_at,
                        'updated_at' => $sourceObs->updated_at,
                    ];
                })
            );
        }
        $result = SourceOfObservationResource::collection($query);

        return response()->json($result);
    }
}
