<?php

declare(strict_types=1);

namespace App\Domains\Station\Http\Controllers;

use App\Domains\Station\Http\Requests\StationPhotoGallery\StoreStationPhotoGalleryRequest;
use App\Domains\Station\Http\Resources\StationPhotoGalleryResource;
use App\Domains\Station\Models\Station\Station;
use App\Domains\Station\Services\StationMediaService;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

/**
 * @group Stations' Documents management
 *
 * APIs for viewing stations' documents and assigning them
 */
class StationPhotoGalleryController extends Controller
{
    /**
     * Create the controller instance.
     *
     * @return void
     */
    public function __construct(
        public StationMediaService $stationMediaService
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
        $response = StationPhotoGalleryResource::collection($station->getMedia('photo_gallery'));

        return response()->json($response);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \App\Domains\Station\Models\Station\Station  $station
     * @param  \App\Domains\Station\Http\Requests\StationPhotoGallery\StoreStationPhotoGalleryRequest  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(Station $station, StoreStationPhotoGalleryRequest $request): JsonResponse
    {
        $this->authorize('update', $station);

        $validated = $request->validated();

        foreach ($validated['photo_gallery'] as $photo) {
            $this->stationMediaService->createNewPhoto($photo, $station, 'photo_gallery');
        }

        $response = StationPhotoGalleryResource::collection($station->getMedia('photo_gallery'));

        return response()->json($response, Response::HTTP_CREATED);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Domains\Station\Models\Station\Station  $station
     * @param  \Spatie\MediaLibrary\MediaCollections\Models\Media  $photo
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy(Station $station, Media $photo): JsonResponse
    {
        $this->authorize('delete', $station);
        $station->deleteMedia($photo);

        return response()->json([], Response::HTTP_NO_CONTENT);
    }
}
