<?php

declare(strict_types=1);

namespace App\Domains\UnitType\Http\Controllers\Lists;

use App\Domains\UnitType\Http\Resources\SamplingProcedureResource;
use App\Domains\UnitType\Models\SamplingProcedure\SamplingProcedure;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * @group SamplingProcedure List
 *
 * APIs for viewing sampling_procedures list
 *
 * @unauthenticated
 */
class SamplingProcedureListController extends Controller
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

        $query = SamplingProcedure::all();
        if ($lang !== false && ($lang == 'id' || $lang == 'en')) {
            return response()->json(
                /** @var string $lang */
                $query->map(function ($item) use ($lang) {
                    /** @var SamplingProcedure $samplingProcedure */
                    $samplingProcedure = $item;

                    return [
                        'id' => $samplingProcedure->id,
                        'value' => $samplingProcedure->value,
                        'description' => $samplingProcedure->getTranslation('description', $lang) != null ? $samplingProcedure->getTranslation('description', $lang) : $samplingProcedure->description,
                        'created_at' => $samplingProcedure->created_at,
                        'updated_at' => $samplingProcedure->updated_at,
                    ];
                })
            );
        }
        $result = SamplingProcedureResource::collection($query);

        return response()->json($result);
    }
}
