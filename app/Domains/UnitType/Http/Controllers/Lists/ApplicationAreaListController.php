<?php

declare(strict_types=1);

namespace App\Domains\UnitType\Http\Controllers\Lists;

use App\Domains\UnitType\Http\Resources\ApplicationAreaResource;
use App\Domains\UnitType\Models\ApplicationArea\ApplicationArea;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * @group ApplicationArea List
 *
 * APIs for viewing application_areas list
 *
 * @unauthenticated
 */
class ApplicationAreaListController extends Controller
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

        $query = ApplicationArea::all();
        if ($lang !== false && ($lang == 'id' || $lang == 'en')) {
            return response()->json(
                /** @var string $lang */
                $query->map(function ($item) use ($lang) {
                    /** @var ApplicationArea $applicationArea */
                    $applicationArea = $item;

                    return [
                        'id' => $applicationArea->id,
                        'notation' => $applicationArea->notation,
                        'name' => $applicationArea->getTranslation('name', $lang) != null ? $applicationArea->getTranslation('name', $lang) : $applicationArea->name,
                        'description' => $applicationArea->getTranslation('description', $lang) != null ? $applicationArea->getTranslation('description', $lang) : $applicationArea->description,
                        'created_at' => $applicationArea->created_at,
                        'updated_at' => $applicationArea->updated_at,
                    ];
                })
            );
        }
        $result = ApplicationAreaResource::collection($query);

        return response()->json($result);
    }
}
