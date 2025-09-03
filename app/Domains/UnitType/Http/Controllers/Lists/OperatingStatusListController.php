<?php

declare(strict_types=1);

namespace App\Domains\UnitType\Http\Controllers\Lists;

use App\Domains\UnitType\Http\Resources\OperatingStatusResource;
use App\Domains\UnitType\Models\OperatingStatus\OperatingStatus;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * @group OperatingStatus List
 *
 * APIs for viewing operating_statuses list
 *
 * @unauthenticated
 */
class OperatingStatusListController extends Controller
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

        $query = OperatingStatus::all();
        if ($lang !== false && ($lang == 'id' || $lang == 'en')) {
            return response()->json(
                /** @var string $lang */
                $query->map(function ($item) use ($lang) {
                    /** @var OperatingStatus $operatingStatus */
                    $operatingStatus = $item;

                    return [
                        'id' => $operatingStatus->id,
                        'value' => $operatingStatus->value,
                        'description' => $operatingStatus->getTranslation('description', $lang) != null ? $operatingStatus->getTranslation('description', $lang) : $operatingStatus->description,
                        'created_at' => $operatingStatus->created_at,
                        'updated_at' => $operatingStatus->updated_at,
                    ];
                })
            );
        }
        $result = OperatingStatusResource::collection($query);

        return response()->json($result);
    }
}
