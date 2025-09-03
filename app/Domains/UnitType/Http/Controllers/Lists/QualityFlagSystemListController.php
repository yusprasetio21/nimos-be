<?php

declare(strict_types=1);

namespace App\Domains\UnitType\Http\Controllers\Lists;

use App\Domains\UnitType\Http\Resources\QualityFlagSystemResource;
use App\Domains\UnitType\Models\QualityFlagSystem\QualityFlagSystem;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * @group QualityFlagSystem List
 *
 * APIs for viewing quality_flag_systems list
 *
 * @unauthenticated
 */
class QualityFlagSystemListController extends Controller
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

        $query = QualityFlagSystem::all();
        if ($lang !== false && ($lang == 'id' || $lang == 'en')) {
            return response()->json(
                /** @var string $lang */
                $query->map(function ($item) use ($lang) {
                    /** @var QualityFlagSystem $quality */
                    $quality = $item;

                    return [
                        'id' => $quality->id,
                        'notation' => $quality->notation,
                        'name' => $quality->getTranslation('name', $lang) != null ? $quality->getTranslation('name', $lang) : $quality->name,
                        'description' => $quality->getTranslation('description', $lang) != null ? $quality->getTranslation('description', $lang) : $quality->description,
                        'created_at' => $quality->created_at,
                        'updated_at' => $quality->updated_at,
                    ];
                })
            );
        }
        $result = QualityFlagSystemResource::collection($query);

        return response()->json($result);
    }
}
