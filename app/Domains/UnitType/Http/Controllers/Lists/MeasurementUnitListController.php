<?php

declare(strict_types=1);

namespace App\Domains\UnitType\Http\Controllers\Lists;

use App\Domains\UnitType\Http\Resources\MeasurementUnitResource;
use App\Domains\UnitType\Models\MeasurementUnit\MeasurementUnit;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;

/**
 * @group MeasurementUnit List
 *
 * APIs for viewing manufacturers list
 *
 * @unauthenticated
 */
class MeasurementUnitListController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function __invoke(): JsonResponse
    {
        $query = MeasurementUnit::all();
        $result = MeasurementUnitResource::collection($query);

        return response()->json($result);
    }
}
