<?php

declare(strict_types=1);

namespace App\Domains\UnitType\Http\Controllers\Lists;

use App\Domains\UnitType\Http\Resources\DataFormatResource;
use App\Domains\UnitType\Models\DataFormat\DataFormat;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * @group DataFormat List
 *
 * APIs for viewing data_formats list
 *
 * @unauthenticated
 */
class DataFormatListController extends Controller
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

        $query = DataFormat::all();
        if ($lang !== false && ($lang == 'id' || $lang == 'en')) {
            return response()->json(
                /** @var string $lang */
                $query->map(function ($item) use ($lang) {
                    /** @var DataFormat $dataFormat */
                    $dataFormat = $item;

                    return [
                        'id' => $dataFormat->id,
                        'notation' => $dataFormat->notation,
                        'name' => $dataFormat->getTranslation('name', $lang) != null ? $dataFormat->getTranslation('name', $lang) : $dataFormat->name,
                        'description' => $dataFormat->getTranslation('description', $lang) != null ? $dataFormat->getTranslation('description', $lang) : $dataFormat->description,
                        'created_at' => $dataFormat->created_at,
                        'updated_at' => $dataFormat->updated_at,
                    ];
                })
            );
        }
        $result = DataFormatResource::collection($query);

        return response()->json($result);
    }
}
