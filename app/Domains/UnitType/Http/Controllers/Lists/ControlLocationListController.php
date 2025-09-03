<?php

declare(strict_types=1);

namespace App\Domains\UnitType\Http\Controllers\Lists;

use App\Domains\UnitType\Http\Resources\ControlLocationResource;
use App\Domains\UnitType\Models\ControlLocation\ControlLocation;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * @group ControlLocation List
 *
 * APIs for viewing control_locations list
 *
 * @unauthenticated
 */
class ControlLocationListController extends Controller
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

        $query = ControlLocation::all();
        if ($lang !== false && ($lang == 'id' || $lang == 'en')) {
            return response()->json(
                /** @var string $lang */
                $query->map(function ($item) use ($lang) {
                    /** @var ControlLocation $controlLocation */
                    $controlLocation = $item;

                    return [
                        'id' => $controlLocation->id,
                        'notation' => $controlLocation->notation,
                        'name' => $controlLocation->getTranslation('name', $lang) != null ? $controlLocation->getTranslation('name', $lang) : $controlLocation->name,
                        'description' => $controlLocation->getTranslation('description', $lang) != null ? $controlLocation->getTranslation('description', $lang) : $controlLocation->description,
                        'created_at' => $controlLocation->created_at,
                        'updated_at' => $controlLocation->updated_at,
                    ];
                })
            );
        }
        $result = ControlLocationResource::collection($query);

        return response()->json($result);
    }
}
