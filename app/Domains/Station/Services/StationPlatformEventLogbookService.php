<?php

declare(strict_types=1);

namespace App\Domains\Station\Services;

use App\Domains\Station\Models\Station\Station;
use App\Domains\Station\Models\StationPlatformEventLogbook\StationPlatformEventLogbook;

class StationPlatformEventLogbookService
{
    /**
     * Create new StationPlatformEventLogbook
     *
     * @param  array  $platformEventLogbook
     * @param  Station  $station
     * @return StationPlatformEventLogbook
     */
    public function createNew(array $platformEventLogbook, Station $station): StationPlatformEventLogbook
    {
        return StationPlatformEventLogbook::create([
            'station_id' => $station->id,
            'from' => $platformEventLogbook['from'] ?? null,
            'platform_event_id' => $platformEventLogbook['platform_event_id'] ?? null,
            'description' => $platformEventLogbook['description'] ?? null,
            'author' => $platformEventLogbook['author'] ?? null,
            'online_reference' => $platformEventLogbook['online_reference'],
        ]);
    }

    /**
     * Bulk create StationPlatformEventLogbook
     *
     * @param  array  $platformEventLogbooks
     * @param  Station  $station
     * @return void
     */
    public function bulkCreate(array $platformEventLogbooks, Station $station): void
    {
        foreach ($platformEventLogbooks as $platformEventLogbook) {
            $this->createNew($platformEventLogbook, $station);
        }
    }

    /**
     * Sync StationPlatformEventLogbook with Station
     *
     * @param  array  $stationPlatformEventLogbooks
     * @param  Station  $station
     * @return void
     */
    public function sync(array $stationPlatformEventLogbooks, Station $station): void
    {
        $collection = collect($stationPlatformEventLogbooks);
        $withIds = $collection->filter(fn ($v) => collect($v)->has('id'));
        $withoutIds = $collection->reject(fn ($v) => collect($v)->has('id'));
        $ids = $withIds->pluck('id');

        $withoutIds->each(function ($stationPlatformEventLogbook) use ($station, $ids) {
            $newStationPlatformEventLogbook = $this->createNew($stationPlatformEventLogbook, $station);
            $ids->push($newStationPlatformEventLogbook->id);
        });

        $withIds->each(function ($value) {
            /** @var StationPlatformEventLogbook $stationPlatformEventLogbook */
            $stationPlatformEventLogbook = StationPlatformEventLogbook::find($value['id']);
            $stationPlatformEventLogbook->from = $value['from'] ?? $stationPlatformEventLogbook->from;
            $stationPlatformEventLogbook->to = $value['to'] ?? $stationPlatformEventLogbook->to;
            $stationPlatformEventLogbook->description = $value['description'] ?? $stationPlatformEventLogbook->description;
            $stationPlatformEventLogbook->author = $value['author'] ?? $stationPlatformEventLogbook->author;
            $stationPlatformEventLogbook->online_reference = $value['online_reference'] ?? $stationPlatformEventLogbook->online_reference;
            $stationPlatformEventLogbook->station_id = $value['station_id'] ?? $stationPlatformEventLogbook->station_id;
            $stationPlatformEventLogbook->platform_event_id = $value['platform_event_id'] ?? $stationPlatformEventLogbook->platform_event_id;
            $stationPlatformEventLogbook->save();
        });
        $station->stationPlatformEventLogbooks()->whereNotIn('id', $ids->toArray())->delete();
    }
}
