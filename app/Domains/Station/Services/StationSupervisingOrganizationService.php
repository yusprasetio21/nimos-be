<?php

declare(strict_types=1);

namespace App\Domains\Station\Services;

use App\Domains\Station\Models\Station\Station;
use App\Domains\Station\Models\Station\StationSupervisingOrganization;

class StationSupervisingOrganizationService
{
    /**
     * Create new StationSupervisingOrganization
     *
     * @param  array  $supervisingOrganization
     * @param  Station  $station
     * @return StationSupervisingOrganization
     */
    public function createNew(array $supervisingOrganization, Station $station): StationSupervisingOrganization
    {
        return StationSupervisingOrganization::create([
            'supervising_organization_id' => $supervisingOrganization['organization_id'] ?? null,
            'station_id' => $station->id,
            'from' => $supervisingOrganization['from'] ?? null,
        ]);
    }

    /**
     * Bulk create StationSupervisingOrganization
     *
     * @param  array  $supervisingOrganizations
     * @param  Station  $station
     * @return void
     */
    public function bulkCreate(array $supervisingOrganizations, Station $station): void
    {
        foreach ($supervisingOrganizations as $supervisingOrganization) {
            $this->createNew($supervisingOrganization, $station);
        }
    }

    /**
     * Sync StationSupervisingOrganization with Station
     *
     * @param  array  $stationSupervisingOrganizations
     * @param  Station  $station
     * @return void
     */
    public function sync(array $stationSupervisingOrganizations, Station $station): void
    {
        $collection = collect($stationSupervisingOrganizations);
        $withIds = $collection->filter(fn ($v) => collect($v)->has('id'));
        $withoutIds = $collection->reject(fn ($v) => collect($v)->has('id'));
        $ids = $withIds->pluck('id');

        $withoutIds->each(function ($stationSupervisingOrganization) use ($station, $ids) {
            $newStationSupervisingOrganization = $this->createNew($stationSupervisingOrganization, $station);
            $ids->push($newStationSupervisingOrganization->id);
        });

        $withIds->each(function ($value) {
            /** @var StationSupervisingOrganization $stationSupervisingOrganization */
            $stationSupervisingOrganization = StationSupervisingOrganization::find($value['id']);
            $stationSupervisingOrganization->from = $value['from'] ?? $stationSupervisingOrganization->from;
            $stationSupervisingOrganization->to = $value['to'] ?? $stationSupervisingOrganization->to;
            $stationSupervisingOrganization->supervising_organization_id = $value['organization_id'] ?? $stationSupervisingOrganization->supervising_organization_id;
            $stationSupervisingOrganization->save();
        });
        $station->stationSupervisingOrganizations()->whereNotIn('id', $ids->toArray())->delete();
    }
}
