<?php

declare(strict_types=1);

namespace App\Domains\UnitType\Http\Controllers\Lists\Trees;

use App\Domains\UnitType\Http\Resources\ProgramTypeResource;
use App\Domains\UnitType\Models\ProgramType\ProgramType;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;

/**
 * @group Program Tree
 *
 * API for getting ProgramType Tree
 *
 * @unauthenticated
 */
class ProgramTree extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function __invoke(): JsonResponse
    {
        $query = ProgramType::with('children')->whereNull('parent_id')->get();
        $result = ProgramTypeResource::collection($query);

        return response()->json($result);
    }
}
