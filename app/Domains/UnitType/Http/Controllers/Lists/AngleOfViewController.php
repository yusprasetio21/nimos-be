<?php

declare(strict_types=1);

namespace App\Domains\UnitType\Http\Controllers\Lists;

use App\Domains\UnitType\Http\Resources\AngleOfViewResource;
use App\Domains\UnitType\Models\AngleOfView\AngleOfView;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Spatie\QueryBuilder\QueryBuilder;

/**
 * @group AngleOfView List
 *
 * APIs for viewing angle_of_views list
 *
 * @unauthenticated
 */
class AngleOfViewController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function __invoke(): JsonResponse
    {
        $query = QueryBuilder::for(AngleOfView::class)
            ->allowedFilters([
                'value',
                'description',
            ])
            ->allowedFields([
                'id', 'value', 'description', 'created_at', 'updated_at',
            ])
            ->allowedIncludes([
                'value',
            ])
            ->get();
        $result = AngleOfViewResource::collection($query);

        return response()->json($result);
    }
}
