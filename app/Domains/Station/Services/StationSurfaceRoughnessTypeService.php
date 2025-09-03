<?php

declare(strict_types=1);

namespace App\Domains\Station\Services;

use App\Domains\Station\Models\Station\Station;
use App\Domains\Station\Models\Station\StationSurfaceRoughnessType;
use App\Domains\UnitType\Models\SurfaceRoughnessType\SurfaceRoughnessType;

class StationSurfaceRoughnessTypeService
{
    /**
     * Create new StationSurfaceRoughnessType
     *
     * @param  array  $surfaceRoughness
     * @param  Station  $station
     * @return StationSurfaceRoughnessType
     */
    public function createNew(array $surfaceRoughness, Station $station): StationSurfaceRoughnessType
    {
        /** @var SurfaceRoughnessType $surfaceRoughnessType */
        $surfaceRoughnessType = SurfaceRoughnessType::find($surfaceRoughness['surface_roughness_id']);

        return StationSurfaceRoughnessType::create([
            'surface_roughness_type_id' => $surfaceRoughnessType->id,
            'station_id' => $station->id,
            'from' => $surfaceRoughness['from'] ?? null,
        ]);
    }

    /**
     * Bulk create StationSurfaceRoughnessType
     *
     * @param  array  $surfaceRoughnesss
     * @param  Station  $station
     * @return void
     */
    public function bulkCreate(array $surfaceRoughnesss, Station $station): void
    {
        foreach ($surfaceRoughnesss as $surfaceRoughness) {
            $this->createNew($surfaceRoughness, $station);
        }
    }

    /**
     * Sync StationSurfaceRoughnessType with Station
     *
     * @param  array  $stationSurfaceRoughnessTypes
     * @param  Station  $station
     * @return void
     */
    public function sync(array $stationSurfaceRoughnessTypes, Station $station): void
    {
        $collection = collect($stationSurfaceRoughnessTypes);
        $withIds = $collection->filter(fn ($v) => collect($v)->has('id'));
        $withoutIds = $collection->reject(fn ($v) => collect($v)->has('id'));
        $ids = $withIds->pluck('id');

        $withoutIds->each(function ($stationSurfaceRoughnessType) use ($station, $ids) {
            $newStationSurfaceRoughnessType = $this->createNew($stationSurfaceRoughnessType, $station);
            $ids->push($newStationSurfaceRoughnessType->id);
        });

        $withIds->each(function ($value) {
            /** @var StationSurfaceRoughnessType $stationSurfaceRoughnessType */
            $stationSurfaceRoughnessType = StationSurfaceRoughnessType::find($value['id']);
            $stationSurfaceRoughnessType->from = $value['from'] ?? $stationSurfaceRoughnessType->from;
            $stationSurfaceRoughnessType->surface_roughness_type_id = $value['surface_roughness_type_id'] ?? $stationSurfaceRoughnessType->surface_roughness_type_id;
            $stationSurfaceRoughnessType->save();
        });
        $station->stationSurfaceRoughnessTypes()->whereNotIn('id', $ids->toArray())->delete();
    }
}
