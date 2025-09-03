<?php

declare(strict_types=1);

namespace App\Domains\Station\Services;

use App\Domains\Station\Models\Station\Station;
use App\Domains\Station\Models\Station\StationClimateZone;

class StationClimateZoneService
{
    /**
     * Create new StationClimateZone
     *
     * @param  array  $climateZone
     * @param  Station  $station
     * @return StationClimateZone
     */
    public function createNew(array $climateZone, Station $station): StationClimateZone
    {
        return StationClimateZone::create([
            'climate_zone_id' => $climateZone['climate_zone_id'] ?? null,
            'station_id' => $station->id,
            'from' => $climateZone['from'] ?? null,
        ]);
    }

    /**
     * Bulk create StationClimateZone
     *
     * @param  array  $climateZones
     * @param  Station  $station
     * @return void
     */
    public function bulkCreate(array $climateZones, Station $station): void
    {
        foreach ($climateZones as $climateZone) {
            $this->createNew($climateZone, $station);
        }
    }

    /**
     * Sync StationClimateZone with Station
     *
     * @param  array  $stationClimateZones
     * @param  Station  $station
     * @return void
     */
    public function sync(array $stationClimateZones, Station $station): void
    {
        $collection = collect($stationClimateZones);
        $withIds = $collection->filter(fn ($v) => collect($v)->has('id'));
        $withoutIds = $collection->reject(fn ($v) => collect($v)->has('id'));
        $ids = $withIds->pluck('id');

        $withoutIds->each(function ($stationClimateZone) use ($station, $ids) {
            $newStationClimateZone = $this->createNew($stationClimateZone, $station);
            $ids->push($newStationClimateZone->id);
        });

        $withIds->each(function ($value) {
            /** @var StationClimateZone $stationClimateZone */
            $stationClimateZone = StationClimateZone::find($value['id']);
            $stationClimateZone->from = $value['from'] ?? $stationClimateZone->from;
            $stationClimateZone->climate_zone_id = $value['climate_zone_id'] ?? $stationClimateZone->climate_zone_id;
            $stationClimateZone->save();
        });
        $station->stationClimateZones()->whereNotIn('id', $ids->toArray())->delete();
    }
}
