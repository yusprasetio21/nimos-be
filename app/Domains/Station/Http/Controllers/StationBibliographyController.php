<?php

declare(strict_types=1);

namespace App\Domains\Station\Http\Controllers;

use App\Domains\Station\Http\Requests\StationBibliography\StoreStationBibliographyRequest;
use App\Domains\Station\Models\Station\Station;
use App\Domains\Station\Services\StationBibliographyService;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;

/**
 * @group Stations' Bibliographies management
 *
 * APIs for viewing stations' bibliographies and assigning them
 */
class StationBibliographyController extends Controller
{
    /**
     * Create the controller instance.
     *
     * @return void
     */
    public function __construct(
        public StationBibliographyService $stationBibliographyService
    ) {
        $this->authorizeResource(Station::class, 'station_bibliography');
    }

    /**
     * Display a listing of the resource.
     *
     * @param  \App\Domains\Station\Models\Station\Station  $station
     * @return \Illuminate\Http\JsonResponse
     */
    public function index(Station $station): JsonResponse
    {
        $bibliography = $station->bibliographies;

        return response()->json($bibliography);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \App\Domains\Station\Models\Station\Station  $station
     * @param  \App\Domains\Station\Http\Requests\StationBibliography\StoreStationBibliographyRequest  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(Station $station, StoreStationBibliographyRequest $request): JsonResponse
    {
        $validated = $request->validated();

        if (! array_key_exists('bibliographies', $validated)) {
            return $this->syncEmpty($station);
        }

        if (empty($validated['bibliographies'])) {
            return $this->syncEmpty($station);
        }

        $this->stationBibliographyService->bulkProcess(
            $validated['bibliographies'],
            $station
        );

        return response()->json(
            $station->bibliographies,
            Response::HTTP_CREATED
        );
    }

    private function syncEmpty(Station $station): JsonResponse
    {
        $station->bibliographies()->sync([]);

        return response()->json(
            $station->bibliographies,
            Response::HTTP_NO_CONTENT
        );
    }
}
