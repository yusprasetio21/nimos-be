<?php

declare(strict_types=1);

namespace App\Domains\Station\Http\Controllers;

use App\Domains\Station\Http\Requests\StationDocument\StoreStationDocumentRequest;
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
class StationDocumentController extends Controller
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
        return response()->json(
            $station->getMedia('station_document')->toArray()
        );
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \App\Domains\Station\Models\Station\Station  $station
     * @param  \App\Domains\Station\Http\Requests\StationDocument\StoreStationDocumentRequest  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(Station $station, StoreStationDocumentRequest $request): JsonResponse
    {
        $this->authorize('update', $station);

        $validated = $request->validated();

        if (! array_key_exists('documents', $validated)) {
            return $this->syncEmpty($station);
        }

        if (empty($validated['documents'])) {
            return $this->syncEmpty($station);
        }

        foreach ($validated['documents'] as $document) {
            if (
                array_key_exists('id', $document) &&
                ! empty($document['id'])
            ) {
                /** @var Media $media */
                $media = Media::find($document['id']);

                foreach ($document as $key => $value) {
                    $media->setCustomProperty($key, $value);
                }

                $media->save();
            } else {
                $this->stationMediaService->createNewDocument($document, $station);
            }
        }

        return response()->json(
            $station->getMedia('station_document')->toArray(),
            Response::HTTP_CREATED
        );
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Domains\Station\Models\Station\Station  $station
     * @param  \Spatie\MediaLibrary\MediaCollections\Models\Media  $document
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy(Station $station, Media $document): JsonResponse
    {
        $this->authorize('delete', $station);
        $station->deleteMedia($document);

        return response()->json([], Response::HTTP_NO_CONTENT);
    }

    private function syncEmpty(Station $station): JsonResponse
    {
        $station->clearMediaCollection('station_document');

        return response()->json(
            $station->getMedia('station_document')->toArray(),
            Response::HTTP_NO_CONTENT
        );
    }
}
