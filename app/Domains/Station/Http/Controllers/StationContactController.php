<?php

declare(strict_types=1);

namespace App\Domains\Station\Http\Controllers;

use App\Domains\Auth\Models\User\User;
use App\Domains\Reference\Services\ContactService;
use App\Domains\Station\Http\Requests\StationContact\StoreStationContactRequest;
use App\Domains\Station\Http\Resources\StationContactResource;
use App\Domains\Station\Models\Station\Station;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\QueryBuilder;

/**
 * @group Stations' Contacts management
 *
 * APIs for viewing stations' contacts and assigning them
 */
class StationContactController extends Controller
{
    /**
     * Create the controller instance.
     *
     * @return void
     */
    public function __construct(
        public ContactService $contactService
    ) {
    }

    /**
     * Display a listing of the resource.
     *
     * @param  \App\Domains\Station\Models\Station\Station  $station
     * @return \Illuminate\Http\JsonResponse
     */
    public function index(Station $station): JsonResponse
    {
        $contacts = QueryBuilder::for(User::class)
            ->allowedFilters([
                AllowedFilter::exact('stations.id')->default($station->id),
            ])
            ->with(
                'organization',
                'contact',
                'phone'
            )
            ->get();

        return response()->json(StationContactResource::collection($contacts));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \App\Domains\Station\Models\Station\Station  $station
     * @param  \App\Domains\Station\Http\Requests\StationContact\StoreStationContactRequest  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(Station $station, StoreStationContactRequest $request): JsonResponse
    {
        $this->authorize('update', $station);

        $validated = $request->validated();
        $contacts = [];

        foreach ($validated['contacts'] as $contact) {
            /** @var User $user */
            $user = User::find($contact['user_id']);
            $this->contactService->create($contact, $user);
            array_push($contacts, $user->id);
        }

        $station->users()->sync($contacts);

        return response()->json(
            $station->load(
                'users',
                'users.contact',
                'users.organization'
            ),
            201
        );
    }
}
