<?php

declare(strict_types=1);

namespace App\Domains\UnitType\Http\Controllers\Lists;

use App\Domains\UnitType\Http\Resources\ReferenceTimeResource;
use App\Domains\UnitType\Models\ReferenceTime\ReferenceTime;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * @group ReferenceTime List
 *
 * APIs for viewing reference_times list
 *
 * @unauthenticated
 */
class ReferenceTimeListController extends Controller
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

        $query = ReferenceTime::all();
        if ($lang !== false && ($lang == 'id' || $lang == 'en')) {
            return response()->json(
                /** @var string $lang */
                $query->map(function ($item) use ($lang) {
                    /** @var ReferenceTime $referenceTime */
                    $referenceTime = $item;

                    return [
                        'id' => $referenceTime->id,
                        'notation' => $referenceTime->notation,
                        'name' => $referenceTime->getTranslation('name', $lang) != null ? $referenceTime->getTranslation('name', $lang) : $referenceTime->name,
                        'description' => $referenceTime->getTranslation('description', $lang) != null ? $referenceTime->getTranslation('description', $lang) : $referenceTime->description,
                        'created_at' => $referenceTime->created_at,
                        'updated_at' => $referenceTime->updated_at,
                    ];
                })
            );
        }
        $result = ReferenceTimeResource::collection($query);

        return response()->json($result);
    }
}
