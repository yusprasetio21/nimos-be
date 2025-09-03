<?php

declare(strict_types=1);

namespace App\Domains\Station\Http\Controllers;

use App\Domains\Auth\Models\User\StationUser;
use App\Domains\Station\Http\Requests\UserStation\StoreUserStationRequest;
use App\Domains\Station\Models\Station\Station;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\AllowedInclude;
use Spatie\QueryBuilder\QueryBuilder;

/**
 * @group Users' Stations management
 *
 * APIs for viewing users' stations and assigning them
 */
class UserStationController extends Controller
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
     * @param  \App\Domains\Auth\Models\User\StationUser  $user
     * @return \Illuminate\Http\JsonResponse
     */
    public function index(StationUser $user): JsonResponse
    {
        $query = QueryBuilder::for(Station::class)
            ->allowedFields([
                'identifier',
                'name',
                'date_established',
                'date_closed',
                'station_type',
                'wigos_id',
                'wmo_region',
                'region',
                'provinsi',
                'kabupaten',
                'kecamatan',
                'kelurahan',
                'alamat',
                'station_url',
                'other_url',
                'created_by',
                'updated_by',
                'created_at',
                'updated_at',
                'users.name',
                'users.email',
                'users.password',
                'users.phone.number',
                'users.organization.id',
                'users.organization.email',
                'users.is_active',
            ])
            ->allowedFilters([
                AllowedFilter::exact('users.id')->default($user->id),
            ])
            ->allowedIncludes([
                'users',
                AllowedInclude::count('usersCount'),
            ])
            ->allowedSorts([
                'identifier',
                'name',
                'date_established',
                'date_closed',
                'station_type',
                'wigos_id',
                'wmo_region',
                'region',
                'provinsi',
                'kabupaten',
                'kecamatan',
                'kelurahan',
                'alamat',
                'station_url',
                'other_url',
                'created_by',
                'updated_by',
                'created_at',
                'updated_at',
            ])
            ->jsonPaginate();

        return response()->json($query);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \App\Domains\Auth\Models\User\StationUser  $user
     * @param  \App\Domains\Station\Http\Requests\UserStation\StoreUserStationRequest  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(StationUser $user, StoreUserStationRequest $request): JsonResponse
    {
        $validated = $request->validated();
        $user->stations()->sync($validated['stations']);

        return response()->json($user, 201);
    }

    /**
     * Attach a station to user
     *
     * @param  StationUser  $user
     * @param  Station  $station
     * @return JsonResponse
     */
    public function attach(StationUser $user, Station $station): JsonResponse
    {
        $user->stations()->attach($station->id);

        return response()->json(
            $user->load('stations.address'),
            Response::HTTP_CREATED
        );
    }

    /**
     * Detach a station from user
     *
     * @param  StationUser  $user
     * @param  Station  $station
     * @return JsonResponse
     */
    public function detach(StationUser $user, Station $station): JsonResponse
    {
        $user->stations()->detach($station->id);

        return response()->json($user->load('stations.address'));
    }
}
