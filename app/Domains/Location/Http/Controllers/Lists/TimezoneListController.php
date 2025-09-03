<?php

declare(strict_types=1);

namespace App\Domains\Location\Http\Controllers\Lists;

use App\Domains\Location\Http\Resources\TimezoneResource;
use App\Domains\Location\Models\Timezone\Timezone;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\QueryBuilder;

/**
 * @group Timezone List
 *
 * APIs for viewing timezones list
 *
 * @unauthenticated
 */
class TimezoneListController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function __invoke(): JsonResponse
    {
        $query = QueryBuilder::for(Timezone::class)
            ->allowedFilters([
                'abbr',
                'name',
                'gmt',
                AllowedFilter::exact('id'),
            ])
            ->allowedFields([
                'id',
                'abbr',
                'name',
                'gmt',
            ])
            ->defaultSort('gmt')
            ->allowedSorts([
                'id',
                'abbr',
                'name',
                'gmt',
            ])
            ->get();
        $result = TimezoneResource::collection($query);

        return response()->json($result);
    }
}
