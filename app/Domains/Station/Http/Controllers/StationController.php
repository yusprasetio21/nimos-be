<?php

declare(strict_types=1);

namespace App\Domains\Station\Http\Controllers;

use App\Domains\Station\Http\Requests\Station\StoreStationRequest;
use App\Domains\Station\Http\Requests\Station\UpdateStationRequest;
use App\Domains\Station\Http\Resources\StationShowResource;
use App\Domains\Station\Models\Station\Station;
use App\Domains\Station\Services\StationService;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Validator;

/**
 * @group Station management
 *
 * APIs for managing stations
 */
class StationController extends Controller
{
    /**
     * Create the controller instance.
     *
     * @return void
     */
    public function __construct(
        public StationService $stationService
    ) {
    }

    /**
     * Display a listing of the resource.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Resources\Json\JsonResource
     */
    public function index(Request $request): JsonResource
    {
        $stations = $this->stationService->queryBuilder();

        return StationShowResource::collection($stations);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \App\Domains\Station\Http\Requests\Station\StoreStationRequest  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(StoreStationRequest $request): JsonResponse
    {
        $this->authorize('create', Station::class);

        $station = $this->stationService->createNew($request->validated());
        $response = new StationShowResource($this->stationService->loadForResponse($station));

        return response()->json($response, Response::HTTP_CREATED);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Domains\Station\Models\Station\Station  $station
     * @return \Illuminate\Http\JsonResponse
     */
    public function show(Station $station): JsonResponse
    {
        $response = new StationShowResource($this->stationService->loadForResponse($station));

        return response()->json($response);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Domains\Station\Models\Station\Station  $station
     * @return \Illuminate\Http\JsonResponse
     */
    public function edit(Station $station): JsonResponse
    {
        $this->authorize('update', $station);

        $response = new StationShowResource($this->stationService->loadForResponse($station));

        return response()->json($response);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \App\Domains\Station\Http\Requests\Station\UpdateStationRequest  $request
     * @param  \App\Domains\Station\Models\Station\Station  $station
     * @return \Illuminate\Http\JsonResponse
     */
    public function update(UpdateStationRequest $request, Station $station): JsonResponse
    {
        $this->authorize('update', $station);

        $station = $this->stationService->update($station, $request->validated());
        $response = new StationShowResource($this->stationService->loadForResponse($station));

        return response()->json($response, Response::HTTP_OK);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Domains\Station\Models\Station\Station  $station
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy(Station $station): JsonResponse
    {
        $this->authorize('delete', $station);

        return response()->json($station->delete(), Response::HTTP_NO_CONTENT);
    }

    /**
     * Bulk remove the specified resource from storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroyMany(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'data' => ['required', 'array'],
        ]);

        if ($validator->fails()) {
            return response()->json([
                'errors' => $validator->errors(),
                'status' => Response::HTTP_BAD_REQUEST,
            ], Response::HTTP_BAD_REQUEST);
        }

        $validated = $validator->validated();
        Station::whereIn('id', $validated['data'])->delete();

        return response()->json($request['data'], Response::HTTP_NO_CONTENT);
    }
}
