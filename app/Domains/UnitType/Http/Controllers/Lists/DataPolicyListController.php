<?php

declare(strict_types=1);

namespace App\Domains\UnitType\Http\Controllers\Lists;

use App\Domains\UnitType\Http\Resources\DataPolicyResource;
use App\Domains\UnitType\Models\DataPolicy\DataPolicy;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * @group DataPolicy List
 *
 * APIs for viewing data_policies list
 *
 * @unauthenticated
 */
class DataPolicyListController extends Controller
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

        $query = DataPolicy::all();
        if ($lang !== false && ($lang == 'id' || $lang == 'en')) {
            return response()->json(
                /** @var string $lang */
                $query->map(function ($item) use ($lang) {
                    /** @var DataPolicy $dataPolicy */
                    $dataPolicy = $item;

                    return [
                        'id' => $dataPolicy->id,
                        'notation' => $dataPolicy->notation,
                        'name' => $dataPolicy->getTranslation('name', $lang) != null ? $dataPolicy->getTranslation('name', $lang) : $dataPolicy->name,
                        'description' => $dataPolicy->getTranslation('description', $lang) != null ? $dataPolicy->getTranslation('description', $lang) : $dataPolicy->description,
                        'created_at' => $dataPolicy->created_at,
                        'updated_at' => $dataPolicy->updated_at,
                    ];
                })
            );
        }
        $result = DataPolicyResource::collection($query);

        return response()->json($result);
    }
}
