<?php

declare(strict_types=1);

namespace App\Domains\UnitType\Http\Controllers\Lists\Trees;

use App\Domains\UnitType\Http\Resources\ObservedVariableResource;
use App\Domains\UnitType\Models\ObservedVariable\ObservedVariable;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;

/**
 * @group Variable Tree
 *
 * API for getting ObservedVariable Tree
 *
 * @unauthenticated
 */
class VariableTree extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function __invoke(): JsonResponse
    {
        $query = ObservedVariable::with('children')->whereNull('parent_id')->get();
        $result = ObservedVariableResource::collection($query);

        return response()->json($result);
    }
}
