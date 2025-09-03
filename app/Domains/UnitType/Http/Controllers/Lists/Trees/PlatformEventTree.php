<?php

declare(strict_types=1);

namespace App\Domains\UnitType\Http\Controllers\Lists\Trees;

use App\Domains\UnitType\Http\Resources\PlatformEventResource;
use App\Domains\UnitType\Models\PlatformEvent\PlatformEvent;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;

/**
 * @group Method Tree
 *
 * API for getting PlatformEvent Tree
 *
 * @unauthenticated
 */
class PlatformEventTree extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function __invoke(): JsonResponse
    {
        $query = PlatformEvent::with('children')->whereNull('parent_id')->get();
        $result = PlatformEventResource::collection($query);

        return response()->json($result);
    }
}
