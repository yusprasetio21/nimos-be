<?php

declare(strict_types=1);

namespace App\Domains\Station\Http\Controllers;

use App\Domains\Auth\Models\User\User;
use App\Domains\Station\Http\Requests\StationUser\StoreStationUserRequest;
use App\Domains\Station\Models\Station\Station;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\AllowedInclude;
use Spatie\QueryBuilder\QueryBuilder;

/**
 * @group Stations' Users management
 *
 * APIs for viewing stations' users and assigning them
 */
class StationUserController extends Controller
{
    /**
     * Create the controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->authorizeResource(Station::class, 'station_user');
    }

    /**
     * Display a listing of the resource.
     *
     * @param  \App\Domains\Station\Models\Station\Station  $station
     * @return \Illuminate\Http\JsonResponse
     */
    public function index(Station $station): JsonResponse
    {
        $query = QueryBuilder::for(User::class)
            ->allowedFields([
                'name',
                'email',
                'password',
                'phone.number',
                'kategori_id',
                'organization_id',
                'email_instansi',
                'is_active',
                'stations.identifier',
                'stations.name',
                'stations.date_established',
                'stations.date_closed',
                'stations.station_type',
                'stations.wigos_id',
                'stations.wmo_region',
                'stations.province.name',
                'stations.address.address',
                'stations.station_url',
                'stations.other_url',
                'stations.created_by',
                'stations.updated_by',
            ])
            ->allowedFilters([
                AllowedFilter::exact('stations.id')->default($station->id),
            ])
            ->allowedIncludes([
                'stations',
                AllowedInclude::count('stationsCount'),
            ])
            ->allowedSorts([
                'name',
                'email',
                'password',
                'phone.number',
                'organization.id',
                'organization.email',
                'is_active',
                'stations.id',
            ])
            ->jsonPaginate();

        return response()->json($query);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \App\Domains\Station\Models\Station\Station  $station
     * @param  \App\Domains\Station\Http\Requests\StationUser\StoreStationUserRequest  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(Station $station, StoreStationUserRequest $request): JsonResponse
    {
        $validated = $request->validated();
        $station->users()->sync($validated['users']);

        return response()->json($station, 201);
    }
}
