<?php

declare(strict_types=1);

namespace App\Domains\UnitType\Http\Controllers\Lists;

use App\Domains\UnitType\Http\Resources\PolarizationResource;
use App\Domains\UnitType\Models\Polarization\Polarization;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * @group Polarization List
 *
 * APIs for viewing polarizations list
 *
 * @unauthenticated
 */
class PolarizationListController extends Controller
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

        $query = Polarization::all();
        if ($lang !== false && ($lang == 'id' || $lang == 'en')) {
            return response()->json(
                /** @var string $lang */
                $query->map(function ($item) use ($lang) {
                    /** @var Polarization $polarization */
                    $polarization = $item;

                    return [
                        'id' => $polarization->id,
                        'notation' => $polarization->notation,
                        'name' => $polarization->getTranslation('name', $lang) != null ? $polarization->getTranslation('name', $lang) : $polarization->name,
                        'description' => $polarization->getTranslation('description', $lang) != null ? $polarization->getTranslation('description', $lang) : $polarization->description,
                        'created_at' => $polarization->created_at,
                        'updated_at' => $polarization->updated_at,
                    ];
                })
            );
        }
        $result = PolarizationResource::collection($query);

        return response()->json($result);
    }
}
