<?php

declare(strict_types=1);

namespace App\Domains\Station\Http\Controllers\Lists;

use App\Domains\Station\Http\Resources\ProgramResource;
use App\Domains\Station\Models\Program\Program;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\QueryBuilder;

/**
 * @group Program List
 *
 * APIs for viewing users list
 *
 * @unauthenticated
 */
class ProgramListController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function __invoke(): JsonResponse
    {
        $query = QueryBuilder::for(Program::class)
            ->allowedFilters([
                'program_specific_identifier',
                AllowedFilter::exact('id'),
                AllowedFilter::exact('stations.id'),
                AllowedFilter::exact('observations.id'),
            ])
            ->allowedIncludes([
                'observations',
                'stations',
            ])
            ->get();
        $result = ProgramResource::collection($query);

        return response()->json($result);
    }
}
