<?php

declare(strict_types=1);

namespace App\Domains\Station\Services;

use App\Domains\Station\Models\Station\Station;
use App\Domains\Station\Models\StationSiteDescription\StationSiteDescription;

class StationSiteDescriptionService
{
    /**
     * Create new StationSiteDescription
     *
     * @param  array  $siteDescription
     * @param  Station  $station
     * @return StationSiteDescription
     */
    public function createNew(array $siteDescription, Station $station): StationSiteDescription
    {
        return StationSiteDescription::create([
            'station_id' => $station->id,
            'value' => $siteDescription['value'] ?? null,
            'from' => $siteDescription['from'] ?? null,
        ]);
    }

    /**
     * Bulk create StationSiteDescription
     *
     * @param  array  $siteDescriptions
     * @param  Station  $station
     * @return void
     */
    public function bulkCreate(array $siteDescriptions, Station $station): void
    {
        foreach ($siteDescriptions as $siteDescription) {
            $this->createNew($siteDescription, $station);
        }
    }

    /**
     * Sync StationSiteDescription with Station
     *
     * @param  array  $stationSiteDescriptions
     * @param  Station  $station
     * @return void
     */
    public function sync(array $stationSiteDescriptions, Station $station): void
    {
        $collection = collect($stationSiteDescriptions);
        $withIds = $collection->filter(fn ($v) => collect($v)->has('id'));
        $withoutIds = $collection->reject(fn ($v) => collect($v)->has('id'));
        $ids = $withIds->pluck('id');

        $withoutIds->each(function ($stationSiteDescription) use ($station, $ids) {
            $newStationSiteDescription = $this->createNew($stationSiteDescription, $station);
            $ids->push($newStationSiteDescription->id);
        });

        $withIds->each(function ($value) {
            /** @var StationSiteDescription $stationSiteDescription */
            $stationSiteDescription = StationSiteDescription::find($value['id']);
            $stationSiteDescription->from = $value['from'] ?? $stationSiteDescription->from;
            $stationSiteDescription->to = $value['to'] ?? $stationSiteDescription->to;
            $stationSiteDescription->value = $value['value'] ?? $stationSiteDescription->value;
            $stationSiteDescription->save();
        });
        $station->stationSiteDescriptions()->whereNotIn('id', $ids->toArray())->delete();
    }
}
