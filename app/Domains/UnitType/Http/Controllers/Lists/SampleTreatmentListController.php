<?php

declare(strict_types=1);

namespace App\Domains\UnitType\Http\Controllers\Lists;

use App\Domains\UnitType\Http\Resources\SampleTreatmentResource;
use App\Domains\UnitType\Models\SampleTreatment\SampleTreatment;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * @group SampleTreatment List
 *
 * APIs for viewing sample_treatment list
 *
 * @unauthenticated
 */
class SampleTreatmentListController extends Controller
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

        $query = SampleTreatment::all();
        if ($lang !== false && ($lang == 'id' || $lang == 'en')) {
            return response()->json(
                /** @var string $lang */
                $query->map(function ($item) use ($lang) {
                    /** @var SampleTreatment $treatment */
                    $treatment = $item;

                    return [
                        'id' => $treatment->id,
                        'notation' => $treatment->notation,
                        'name' => $treatment->getTranslation('name', $lang) != null ? $treatment->getTranslation('name', $lang) : $treatment->name,
                        'description' => $treatment->getTranslation('description', $lang) != null ? $treatment->getTranslation('description', $lang) : $treatment->description,
                        'created_at' => $treatment->created_at,
                        'updated_at' => $treatment->updated_at,
                    ];
                })
            );
        }
        $result = SampleTreatmentResource::collection($query);

        return response()->json($result);
    }
}
