<?php

declare(strict_types=1);

namespace App\Domains\Station\Services;

use App\Domains\Station\Models\Station\Station;
use App\Domains\Station\Models\StationAlias\StationAlias;

class StationAliasService
{
    /**
     * Create new StationAlias
     *
     * @param  array  $stationAlias
     * @param  Station  $station
     * @return StationAlias
     */
    public function createNew(array $stationAlias, Station $station): StationAlias
    {
        return StationAlias::create([
            'station_id' => $station->id,
            'name' => $stationAlias['name'] ?? null,
        ]);
    }

    /**
     * Bulk create StationAlias
     *
     * @param  array  $stationAliases
     * @param  Station  $station
     * @return void
     */
    public function bulkCreate(array $stationAliases, Station $station): void
    {
        foreach ($stationAliases as $stationAlias) {
            $this->createNew($stationAlias, $station);
        }
    }

    /**
     * Sync StationAlias with Station
     *
     * @param  array  $stationAliases
     * @param  Station  $station
     * @return void
     */
    public function sync(array $stationAliases, Station $station): void
    {
        $collection = collect($stationAliases);
        $withIds = $collection->filter(fn ($v) => collect($v)->has('id'));
        $withoutIds = $collection->reject(fn ($v) => collect($v)->has('id'));
        $ids = $withIds->pluck('id');

        $withoutIds->each(function ($stationAlias) use ($station, $ids) {
            $newStationAlias = $this->createNew($stationAlias, $station);
            $ids->push($newStationAlias->id);
        });

        $withIds->each(function ($value) {
            /** @var StationAlias $stationAlias */
            $stationAlias = StationAlias::find($value['id']);
            $stationAlias->name = $value['name'] ?? $stationAlias->name;
            $stationAlias->save();
        });
        $station->stationAliases()->whereNotIn('id', $ids->toArray())->delete();
    }
}
