<?php

declare(strict_types=1);

namespace App\Domains\Station\Services;

use App\Domains\Station\Models\Station\Station;
use App\Domains\Station\Models\Station\StationTimezone;

class StationTimezoneService
{
    /**
     * Create new StationTimezone
     *
     * @param  array  $timezone
     * @param  Station  $station
     * @return StationTimezone
     */
    public function createNew(array $timezone, Station $station): StationTimezone
    {
        return StationTimezone::create([
            'timezone_id' => $timezone['timezone_id'] ?? null,
            'station_id' => $station->id,
            'from' => $timezone['from'] ?? null,
        ]);
    }

    /**
     * Bulk create StationTimezone
     *
     * @param  array  $timezones
     * @param  Station  $station
     * @return void
     */
    public function bulkCreate(array $timezones, Station $station): void
    {
        foreach ($timezones as $timezone) {
            $this->createNew($timezone, $station);
        }
    }

    /**
     * Sync StationTimezone with Station
     *
     * @param  array  $stationTimezones
     * @param  Station  $station
     * @return void
     */
    public function sync(array $stationTimezones, Station $station): void
    {
        $collection = collect($stationTimezones);
        $withIds = $collection->filter(fn ($v) => collect($v)->has('id'));
        $withoutIds = $collection->reject(fn ($v) => collect($v)->has('id'));
        $ids = $withIds->pluck('id');

        $withoutIds->each(function ($stationTimezone) use ($station, $ids) {
            $newStationTimezone = $this->createNew($stationTimezone, $station);
            $ids->push($newStationTimezone->id);
        });

        $withIds->each(function ($value) {
            /** @var StationTimezone $stationTimezone */
            $stationTimezone = StationTimezone::find($value['id']);
            $stationTimezone->from = $value['from'] ?? $stationTimezone->from;
            $stationTimezone->to = $value['to'] ?? $stationTimezone->to;
            $stationTimezone->timezone_id = $value['timezone_id'] ?? $stationTimezone->timezone_id;
            $stationTimezone->save();
        });
        $station->stationTimezones()->whereNotIn('id', $ids->toArray())->delete();
    }
}
