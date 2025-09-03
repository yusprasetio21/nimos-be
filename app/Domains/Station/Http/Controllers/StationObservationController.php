<?php

declare(strict_types=1);

namespace App\Domains\Station\Http\Controllers;

use App\Domains\Station\Http\Requests\StationObservation\StoreStationObservationRequest;
use App\Domains\Station\Http\Requests\StationObservation\UpdateStationObservationRequest;
use App\Domains\Station\Http\Resources\ObservationShowResource;
use App\Domains\Station\Http\Resources\StationListResource;
use App\Domains\Station\Models\Observation\Observation;
use App\Domains\Station\Models\Station\Station;
use App\Domains\Station\Services\ObservationService;
use App\Http\Controllers\Controller;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;

class StationObservationController extends Controller
{
    public function __construct(
        public ObservationService $observationService,
    ) {
    }

    public function index(Station $station): JsonResponse
    {
        /** @var Collection $observations */
        $observations = $station->observations;

        return response()->json(
            ObservationShowResource::collection($observations),
            Response::HTTP_OK
        );
    }

    public function store(Station $station, StoreStationObservationRequest $request): JsonResponse
    {
        $this->observationService->sync($request->validated(), $station);

        /** @var Collection $observations */
        $observations = $station->observations;

        return response()->json(
            ObservationShowResource::collection($observations),
            Response::HTTP_CREATED
        );
    }

    public function show(Station $station, Observation $observation): JsonResponse
    {
        return response()->json(
            new ObservationShowResource($observation),
            Response::HTTP_OK
        );
    }

    public function update(Station $station, Observation $observation, UpdateStationObservationRequest $request): JsonResponse
    {
        $this->observationService->update($request->validated(), $observation);

        return response()->json(
            new ObservationShowResource($observation),
            Response::HTTP_OK
        );
    }

    /**
     * Delete Observation
     *
     * @param  Station  $station
     * @param  Observation  $observation
     * @return JsonResponse
     */
    public function destroy(Station $station, Observation $observation): JsonResponse
    {
        $observation->delete();

        return response()->json(
            new StationListResource($station),
            Response::HTTP_OK
        );
    }
}
