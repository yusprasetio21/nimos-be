<?php

declare(strict_types=1);

namespace App\Domains\Reference\Http\Controllers\Lists;

use App\Domains\Reference\Models\Organization\Organization;
use App\Http\Controllers\Controller;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\QueryBuilder;

/**
 * @group Organization List
 *
 * APIs for viewing organizations list
 *
 * @unauthenticated
 */
class OrganizationListController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function index(): JsonResponse
    {
        $query = QueryBuilder::for(Organization::class)
            ->allowedFields([
                'id',
                'short_name',
                'long_name',
                'category',
                'phone.number',
                'contact.name',
                'contact.email',
                'address.address',
            ])
            ->allowedFilters([
                AllowedFilter::exact('id'),
                AllowedFilter::exact('category'),
                AllowedFilter::exact('is_active'),
                AllowedFilter::exact('is_oscar'),
                AllowedFilter::exact('stations.id'),
                AllowedFilter::exact('stations.users.id'),
            ])
            ->allowedIncludes([
                'users',
                'stations',
                'stationUsers',
                'stations.users',
            ])
            ->with('contact', 'phone', 'address')
            ->get();

        return response()->json(
            $query->loadMissing(
                'users',
                'users.address',
                'stationSupervisingOrganizations'
            )
        );
    }

    public function withStationUserId(int $userId): JsonResponse
    {
        $organizations = Organization::select([
            'id', 'long_name', 'short_name', 'is_oscar',
        ])->withExists(['stationUsers' => function (Builder $query) use ($userId) {
            return $query->where('user_id', $userId);
        }])->get();

        return response()->json($organizations, 200);
    }
}
