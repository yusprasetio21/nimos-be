<?php

declare(strict_types=1);

namespace App\Domains\UnitType\Http\Controllers\Lists;

use App\Domains\UnitType\Http\Resources\InstrumentControlResultResource;
use App\Domains\UnitType\Models\InstrumentControlResult\InstrumentControlResult;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * @group InstrumentControlResult List
 *
 * APIs for viewing instrument_control_results list
 *
 * @unauthenticated
 */
class InstrumentControlResultListController extends Controller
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

        $query = InstrumentControlResult::all();
        if ($lang !== false && ($lang == 'id' || $lang == 'en')) {
            return response()->json(
                /** @var string $lang */
                $query->map(function ($item) use ($lang) {
                    /** @var InstrumentControlResult $instrumnetControlResult */
                    $instrumnetControlResult = $item;

                    return [
                        'id' => $instrumnetControlResult->id,
                        'notation' => $instrumnetControlResult->notation,
                        'name' => $instrumnetControlResult->getTranslation('name', $lang) != null ? $instrumnetControlResult->getTranslation('name', $lang) : $instrumnetControlResult->name,
                        'description' => $instrumnetControlResult->getTranslation('description', $lang) != null ? $instrumnetControlResult->getTranslation('description', $lang) : $instrumnetControlResult->description,
                        'created_at' => $instrumnetControlResult->created_at,
                        'updated_at' => $instrumnetControlResult->updated_at,
                    ];
                })
            );
        }
        $result = InstrumentControlResultResource::collection($query);

        return response()->json($result);
    }
}
