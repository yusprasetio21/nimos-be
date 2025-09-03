<?php

declare(strict_types=1);

namespace App\Domains\UnitType\Http\Controllers\Lists;

use App\Domains\UnitType\Http\Resources\UncertaintyEstimateProcedureResource;
use App\Domains\UnitType\Models\UncertaintyEstimateProcedure\UncertaintyEstimateProcedure;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * @group UncertaintyEstimateProcedure List
 *
 * APIs for viewing transmission_modes list
 *
 * @unauthenticated
 */
class UncertaintyEstimateProcedureListController extends Controller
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

        $query = UncertaintyEstimateProcedure::all();
        if ($lang !== false && ($lang == 'id' || $lang == 'en')) {
            return response()->json(
                /** @var string $lang */
                $query->map(function ($item) use ($lang) {
                    /** @var UncertaintyEstimateProcedure $estimate */
                    $estimate = $item;

                    return [
                        'id' => $estimate->id,
                        'notation' => $estimate->notation,
                        'name' => $estimate->getTranslation('name', $lang) != null ? $estimate->getTranslation('name', $lang) : $estimate->name,
                        'description' => $estimate->getTranslation('description', $lang) != null ? $estimate->getTranslation('description', $lang) : $estimate->description,
                        'created_at' => $estimate->created_at,
                        'updated_at' => $estimate->updated_at,
                    ];
                })
            );
        }

        return response()->json(UncertaintyEstimateProcedureResource::collection($query));
    }
}
