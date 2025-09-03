<?php

declare(strict_types=1);

namespace App\Domains\UnitType\Http\Controllers\Lists;

use App\Domains\UnitType\Http\Resources\DataCentreResource;
use App\Domains\UnitType\Models\DataCentre\DataCentre;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * @group DataCentre List
 *
 * APIs for viewing data_centres list
 *
 * @unauthenticated
 */
class DataCentreController extends Controller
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

        $query = DataCentre::all();
        if ($lang !== false && ($lang == 'id' || $lang == 'en')) {
            return response()->json(
                /** @var string $lang */
                $query->map(function ($item) use ($lang) {
                    /** @var DataCentre $dataCentre */
                    $dataCentre = $item;

                    return [
                        'id' => $dataCentre->id,
                        'value' => $dataCentre->value,
                        'description' => $dataCentre->getTranslation('description', $lang) != null ? $dataCentre->getTranslation('description', $lang) : $dataCentre->description,
                        'created_at' => $dataCentre->created_at,
                        'updated_at' => $dataCentre->updated_at,
                    ];
                })
            );
        }
        $result = DataCentreResource::collection($query);

        return response()->json($result);
    }
}
