<?php

declare(strict_types=1);

namespace App\Domains\Station\Http\Controllers\Lists;

use App\Domains\Auth\Models\User\User;
use App\Domains\Station\Models\Station\Station;
use App\Domains\UnitType\Models\OperatingStatus\OperatingStatus;
use App\Http\Controllers\Controller;
use Illuminate\Database\Eloquent\Builder as EloquentBuilder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\QueryBuilder;

/**
 * @group Station List
 *
 * APIs for viewing users list
 *
 * @unauthenticated
 */
class StationListController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function index(): JsonResponse
    {
        $query = QueryBuilder::for(Station::class)
            ->allowedFields([
                'id',
                'name',
                'identifier',
                'date_established',
                'date_closed',
                'wigos_id',
                'wmo_region_type_id',
                'station_local_type_id',
                'station_usage_detail_type_id',
                'station_type_id',
                'station_url',
                'other_url',
                'created_at',
                'updated_at',
                'created_by',
                'updated_by',
            ])
            ->allowedFilters([
                'name',
                'identifier',
                AllowedFilter::exact('id'),
                AllowedFilter::exact('usageType.id'),
                AllowedFilter::exact('province.id'),
                AllowedFilter::exact('organizations.id'),
                AllowedFilter::exact('users.id'),
                AllowedFilter::exact('users.parent.id'),
            ])
            ->allowedIncludes([
                'users',
                'users.parent',
                'usageType',
                'province',
                'stationSupervisingOrganizations',
                'observations',
                'deployments',
                'instruments',
                'coordinate',
            ])
            ->with(
                // 'stationType',
                // 'wmoRegionType',
                'address',
                'coordinate'
            )
            ->get();

        return response()->json($query);
    }

    /**
     * Get assigned Station
     *
     * @param  Request  $request
     * @return JsonResponse
     */
    public function assigned(User $user, Request $request): JsonResponse
    {
        /** @var User $assignedUser */
        $assignedUser = $user;

        /** @var array|null $queryFilter */
        $queryFilter = $request->query('filter');
        $stationName = (gettype($queryFilter) === 'array' && array_key_exists('name', $queryFilter)) ? $queryFilter['name'] : false;
        $usageTypeId = (gettype($queryFilter) === 'array' && array_key_exists('usageType.id', $queryFilter)) ? $queryFilter['usageType.id'] : false;
        $provinceId = (gettype($queryFilter) === 'array' && array_key_exists('province.id', $queryFilter)) ? $queryFilter['province.id'] : false;
        $organizationId = (gettype($queryFilter) === 'array' && array_key_exists('organizations.id', $queryFilter)) ? $queryFilter['organizations.id'] : false;
        $parentUserId = (gettype($queryFilter) === 'array' && array_key_exists('users.parent.id', $queryFilter)) ? $queryFilter['users.parent.id'] : false;

        /** @var User|null $user */
        $authenticatedUser = $request->user();
        $isFilteringOrganization = $organizationId && ($authenticatedUser instanceof User ? ! $authenticatedUser->hasRole('pic') : false);
        $shouldFilterOrganization = ($organizationId === false) && ($authenticatedUser instanceof User ? ! $authenticatedUser->hasRole('admin') : false);

        $stations = Station::with([
            'usageType',
            'province',
            'organizations',
            'users',
            'organizations.users.parent',
            'organizations.stationSupervisingOrganizations',
        ])->when($stationName, function (EloquentBuilder $query, $stationName) {
            $query->orWhere('stations.name', 'ilike', '%'.$stationName.'%');
        })->when($usageTypeId, function (EloquentBuilder $query, $usageTypeId) {
            $query->whereHas('usageType', fn ($q) => $q->whereIn('usage_types.id', Str::of($usageTypeId)->explode(',')));
        })->when($provinceId, function (EloquentBuilder $query, $provinceId) {
            $query->whereHas('province', fn ($q) => $q->whereIn('provinces.id', Str::of($provinceId)->explode(',')));
        })->when($isFilteringOrganization, function (EloquentBuilder $query) use ($organizationId) {
            $query->whereHas('organizations', fn ($q) => $q->where('organizations.id', $organizationId));
        })->when($shouldFilterOrganization, function (EloquentBuilder $query) use ($assignedUser, $authenticatedUser) {
            /** @var User $currentUser */
            // @phpstan-ignore-next-line
            $currentUser = $authenticatedUser->hasRole('pic') ? $authenticatedUser : $assignedUser;

            /** @var User $parent */
            $parent = $currentUser->hasRole('pic') ? $currentUser : $currentUser->parent;

            /** @var Collection<int|string, mixed> $stations */
            $stations = $parent->stations->load('organizations');

            /** @phpstan-ignore-next-line */
            $organizationIds = $stations->flatMap(fn ($i) => $i->organizations->pluck('id'))->unique();

            // @phpstan-ignore-next-line
            if ($authenticatedUser->hasRole('pic')) {
                // @phpstan-ignore-next-line
                $query->whereHas('users', fn ($q) => $q->where('station_user.user_id', $authenticatedUser->id));
            } else {
                $query->whereHas('organizations', fn ($q) => $q->whereIn('organizations.id', $organizationIds));
            }
        })->when($parentUserId, function (EloquentBuilder $query, $parentUserId) {
            $query->whereHas('users', fn ($q) => $q->orWhere('users.parent_id', $parentUserId));
        })->select([
            'stations.id',
            'stations.name',
            'stations.identifier',
            'stations.wigos_id',
            'stations.usage_type_id',
            'stations.province_id',
        ])->selectRaw('
                exists(
                    select
                        *
                    from
                        "users"
                        inner join "station_user" on "users"."id" = "station_user"."user_id"
                    where
                        "stations"."id" = "station_user"."station_id"
                        and "user_id" = ?
                        and "users"."deleted_at" is null
                ) as "users_exists"
            ', [$assignedUser->id]
        )->get();

        return response()->json(
            collect($stations->map(function ($query) {
                /** @var Station $station */
                $station = $query;

                return [
                    'id' => $station->id,
                    'name' => $station->name,
                    'identifier' => $station->identifier,
                    'wigos_id' => $station->wigos_id,
                    'usage_type_id' => $station->usage_type_id,
                    'province_id' => $station->province_id,
                    'users_exists' => $query->users_exists,
                ];
            })->all())->paginate()->withQueryString()
        );
    }

    public function instrumentGroupByStatus(): JsonResponse
    {
        return response()->json(
            OperatingStatus::with('operatingStatuses')
                ->get()
                ->flatMap(fn ($v) => [$v->value => $v->operatingStatuses->count()])
                ->all()
        );
    }
}
