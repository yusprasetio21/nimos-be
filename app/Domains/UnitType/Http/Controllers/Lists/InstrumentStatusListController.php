<?php

declare(strict_types=1);

namespace App\Domains\UnitType\Http\Controllers\Lists;

use App\Domains\UnitType\Http\Resources\InstrumentStatusResource;
use App\Domains\UnitType\Models\InstrumentStatus\InstrumentStatus;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;

/**
 * @group InstrumentStatus List
 *
 * APIs for viewing instrument_statuses list
 *
 * @unauthenticated
 */
class InstrumentStatusListController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function __invoke(): JsonResponse
    {
        $query = InstrumentStatus::all();
        $result = InstrumentStatusResource::collection($query);

        return response()->json($result);
    }
}
