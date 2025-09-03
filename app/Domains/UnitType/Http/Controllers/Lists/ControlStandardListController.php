<?php

declare(strict_types=1);

namespace App\Domains\UnitType\Http\Controllers\Lists;

use App\Domains\UnitType\Http\Resources\ControlStandardResource;
use App\Domains\UnitType\Models\ControlStandard\ControlStandard;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * @group ControlStandard List
 *
 * APIs for viewing control_standard list
 *
 * @unauthenticated
 */
class ControlStandardListController extends Controller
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

        $query = ControlStandard::all();
        if ($lang !== false && ($lang == 'id' || $lang == 'en')) {
            return response()->json(
                /** @var string $lang */
                $query->map(function ($item) use ($lang) {
                    /** @var ControlStandard $controlStandard */
                    $controlStandard = $item;

                    return [
                        'id' => $controlStandard->id,
                        'notation' => $controlStandard->notation,
                        'name' => $controlStandard->getTranslation('name', $lang) != null ? $controlStandard->getTranslation('name', $lang) : $controlStandard->name,
                        'description' => $controlStandard->getTranslation('description', $lang) != null ? $controlStandard->getTranslation('description', $lang) : $controlStandard->description,
                        'created_at' => $controlStandard->created_at,
                        'updated_at' => $controlStandard->updated_at,
                    ];
                })
            );
        }
        $result = ControlStandardResource::collection($query);

        return response()->json($result);
    }
}
