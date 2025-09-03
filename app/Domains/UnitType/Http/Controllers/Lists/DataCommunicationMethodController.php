<?php

declare(strict_types=1);

namespace App\Domains\UnitType\Http\Controllers\Lists;

use App\Domains\UnitType\Http\Resources\DataCommunicationMethodResource;
use App\Domains\UnitType\Models\DataCommunicationMethod\DataCommunicationMethod;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * @group DataCommunicationMethod List
 *
 * APIs for viewing clim_zone_types list
 *
 * @unauthenticated
 */
class DataCommunicationMethodController extends Controller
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
        $query = DataCommunicationMethod::all();
        if ($lang !== false && ($lang == 'id' || $lang == 'en')) {
            return response()->json(
                /** @var string $lang */
                $query->map(function ($item) use ($lang) {
                    /** @var DataCommunicationMethod $method */
                    $method = $item;

                    return [
                        'id' => $method->id,
                        'notation' => $method->notation,
                        'name' => $method->getTranslation('name', $lang) != null ? $method->getTranslation('name', $lang) : $method->name,
                        'description' => $method->getTranslation('description', $lang) != null ? $method->getTranslation('description', $lang) : $method->description,
                        'created_at' => $method->created_at,
                        'updated_at' => $method->updated_at,
                    ];
                })
            );
        }
        $result = DataCommunicationMethodResource::collection($query);

        return response()->json($result);
    }
}
