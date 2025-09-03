<?php

declare(strict_types=1);

namespace App\Domains\UnitType\Http\Controllers\Lists\Trees;

use App\Domains\UnitType\Http\Resources\ObservingMethodResource;
use App\Domains\UnitType\Models\ObservingMethod\ObservingMethod;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;

/**
 * @group Method Tree
 *
 * API for getting ObservingMethod Tree
 *
 * @unauthenticated
 */
class MethodTree extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function __invoke(): JsonResponse
    {
        $query = ObservingMethod::with('children')->whereNull('parent_id')->get();
        $result = ObservingMethodResource::collection($query);

        return response()->json($result);
    }
}
