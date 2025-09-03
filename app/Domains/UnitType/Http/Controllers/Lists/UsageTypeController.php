<?php

declare(strict_types=1);

namespace App\Domains\UnitType\Http\Controllers\Lists;

use App\Domains\UnitType\Http\Resources\UsageTypeResource;
use App\Domains\UnitType\Models\UsageType\UsageType;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * @group UsageType List
 *
 * APIs for viewing clim_zone_types list
 *
 * @unauthenticated
 */
class UsageTypeController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @param  Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function __invoke(Request $request): JsonResponse
    {
        /** @var array|null $queryFilter */
        $queryFilter = $request->query('filter');
        $lang = (gettype($queryFilter) === 'array' && array_key_exists('lang', $queryFilter)) ? $queryFilter['lang'] : false;

        $query = UsageType::all();

        if ($lang !== false && ($lang == 'id' || $lang == 'en')) {
            return response()->json(
                /** @var string $lang */
                $query->map(function ($item) use ($lang) {
                    /** @var UsageType $usageType */
                    $usageType = $item;

                    return [
                        'id' => $usageType->id,
                        'notation' => $usageType->notation,
                        'name' => $usageType->getTranslation('name', $lang),
                        'description' => $usageType->getTranslation('description', $lang),
                        'code' => $usageType->code,
                        'created_at' => $usageType->created_at,
                        'updated_at' => $usageType->updated_at,
                    ];
                })
            );
        }

        return response()->json(UsageTypeResource::collection($query));
    }
}
