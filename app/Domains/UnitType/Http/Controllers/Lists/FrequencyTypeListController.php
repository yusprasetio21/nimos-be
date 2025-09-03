<?php

declare(strict_types=1);

namespace App\Domains\UnitType\Http\Controllers\Lists;

use App\Domains\UnitType\Http\Resources\FrequencyTypeResource;
use App\Domains\UnitType\Models\FrequencyType\FrequencyType;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * @group FrequencyType List
 *
 * APIs for viewing frequency_types list
 *
 * @unauthenticated
 */
class FrequencyTypeListController extends Controller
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

        $query = FrequencyType::all();
        if ($lang !== false && ($lang == 'id' || $lang == 'en')) {
            return response()->json(
                /** @var string $lang */
                $query->map(function ($item) use ($lang) {
                    /** @var FrequencyType $frequencyType */
                    $frequencyType = $item;

                    return [
                        'id' => $frequencyType->id,
                        'name' => $frequencyType->getTranslation('name', $lang) != null ? $frequencyType->getTranslation('name', $lang) : $frequencyType->name,
                        'description' => $frequencyType->getTranslation('description', $lang) != null ? $frequencyType->getTranslation('description', $lang) : $frequencyType->description,
                        'created_at' => $frequencyType->created_at,
                        'updated_at' => $frequencyType->updated_at,
                    ];
                })
            );
        }
        $result = FrequencyTypeResource::collection($query);

        return response()->json($result);
    }
}
