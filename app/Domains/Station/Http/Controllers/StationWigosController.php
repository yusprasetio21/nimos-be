<?php

declare(strict_types=1);

namespace App\Domains\Station\Http\Controllers;

use App\Domains\Station\Data\WigosData;
use App\Domains\Station\Http\Requests\StationWigos\StoreStationWigosBulkDestroyRequest;
use App\Domains\Station\Http\Requests\StationWigos\StoreStationWigosBulkStoreRequest;
use App\Domains\Station\Http\Requests\StationWigos\StoreStationWigosRequest;
use App\Domains\Station\Models\Station\Station;
use App\Domains\Station\Models\Wigos\Wigos;
use App\Domains\UnitType\Models\UsageType\UsageType;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;

class StationWigosController extends Controller
{
    public function index(Station $station): JsonResponse
    {
        /** @var ?WigosData $wigosData */
        $wigosData = $station->wigos?->getData();

        return response()->json(
            $wigosData?->toString()
        );
    }

    public function latestWigosByUsageType(UsageType $usageType): JsonResponse
    {
        /** @var Wigos $wigos */
        $wigos = Wigos::where('usage_type_id', $usageType->id)
            ->orderBy('sequence', 'desc')
            ->first();

        return response()->json([
            'id' => $wigos->id,
            'wigos_identifier' => $wigos->wigos_identifier,
            'issuer_identifier' => $wigos->issuer_identifier,
            'usage_type' => $usageType,
            'sequence' => $wigos->sequence,
        ]);
    }

    public function store(Station $station, StoreStationWigosRequest $request): JsonResponse
    {
        $validated = $request->validated();

        if (array_key_exists('id', $validated)) {
            /** @var Wigos $wigos */
            $wigos = Wigos::find($validated['id']);
            $wigos->usage_type_id = $validated['usage_type_id'];
            $wigos->sequence = $validated['sequence'];

            if ($wigos->isDirty('usage_type_id')) {
                $this->destroy($station);
            } else {
                $wigos->save();
                $station->wigos_id = $wigos->id;
                $station->save();
            }
        } else {
            /** @var Wigos $wigos */
            $wigos = Wigos::create([
                'usage_type_id' => $validated['usage_type_id'],
                'sequence' => $validated['sequence'],
            ]);

            $station->wigos_id = $wigos->id;
            $station->save();
        }

        /** @var ?WigosData $wigosData */
        $wigosData = $station->wigos?->getData();

        return response()->json(
            $wigosData?->toString()
        );
    }

    public function bulkStore(StoreStationWigosBulkStoreRequest $request): JsonResponse
    {
        $collection = collect($request->validated());

        $collection->each(function ($item) {
            /** @var Station $station */
            $station = Station::find($item['station_id']);

            if (array_key_exists('id', $item)) {
                /** @var Wigos $wigos */
                $wigos = Wigos::find($item['wigos']['id']);
                $wigos->update([
                    'usage_type_id' => $item['wigos']['usage_type_id'],
                    'sequence' => $item['wigos']['sequence'],
                ]);

                $station->wigos_id = $wigos->id;
                $station->save();
            } else {
                /** @var Wigos $wigos */
                $wigos = Wigos::create([
                    'usage_type_id' => $item['wigos']['usage_type_id'],
                    'sequence' => $item['wigos']['sequence'],
                ]);

                $station->wigos_id = $wigos->id;
                $station->save();
            }
        });

        $response = $collection->map(function ($item) {
            /** @var Station $station */
            $station = Station::find($item['station_id']);

            /** @var WigosData $wigosData */
            $wigosData = $station->wigos?->getData();

            return [
                'station_id' => $station->id,
                'wigos_id' => $wigosData->toString(),
            ];
        });

        return response()->json($response);
    }

    public function destroy(Station $station): JsonResponse
    {
        /** @var Wigos $wigos */
        $wigos = $station->wigos;
        $station->wigos_id = null;
        $station->save();

        return response()->json(
            $wigos->delete(),
            Response::HTTP_NO_CONTENT
        );
    }

    public function bulkDestroy(StoreStationWigosBulkDestroyRequest $request): JsonResponse
    {
        $collection = collect($request->validated('stations'));
        $wigosIds = [];

        $collection->each(function ($item) use ($wigosIds) {
            /** @var Station $station */
            $station = Station::find($item);

            /** @var ?Wigos $wigos */
            $wigos = $station->wigos;

            abort_if(is_null($wigos), response()->json([
                'errors' => [
                    [
                        'key' => 'Wigos ID not found',
                        'value' => "Station with id {$station->id} doesn't have Wigos ID",
                    ],
                ],
            ], Response::HTTP_BAD_REQUEST));

            array_push($wigosIds, $wigos->id);
            $station->wigos_id = null;
            $station->save();

            /** @phan-ignore-next-line */
            $wigos->delete();
        });

        return response()->json(
            'Wigos ID '.json_encode($wigosIds).' succesfully deleted',
            Response::HTTP_NO_CONTENT
        );
    }
}
