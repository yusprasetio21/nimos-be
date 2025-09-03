<?php

declare(strict_types=1);

namespace App\Domains\UnitType\Http\Controllers\Lists;

use App\Domains\UnitType\Http\Resources\DirectionOfViewResource;
use App\Domains\UnitType\Models\DirectionOfView\DirectionOfView;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Spatie\QueryBuilder\QueryBuilder;

/**
 * @group DirectionOfView List
 *
 * APIs for viewing direction_of_views list
 *
 * @unauthenticated
 */
class DirectionOfViewController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function __invoke(): JsonResponse
    {
        $query = QueryBuilder::for(DirectionOfView::class)
            ->allowedFilters([
                'notation',
                'name',
                'description',
            ])
            ->allowedFields([
                'id', 'notation', 'name', 'description', 'created_at', 'updated_at',
            ])
            ->allowedIncludes([
                'notation',
            ])
            ->get();
        $result = DirectionOfViewResource::collection($query);

        return response()->json($result);
    }
}
