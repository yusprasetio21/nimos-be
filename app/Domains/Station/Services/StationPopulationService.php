<?php

declare(strict_types=1);

namespace App\Domains\Station\Services;

use App\Domains\Station\Models\Station\Station;
use App\Domains\Station\Models\StationPopulation\StationPopulation;

class StationPopulationService
{
    /**
     * Create new StationPopulation
     *
     * @param  array  $population
     * @param  Station  $station
     * @return StationPopulation
     */
    public function createNew(array $population, Station $station): StationPopulation
    {
        return StationPopulation::create([
            'station_id' => $station->id,
            'population_in_10km_thousands' => $population['population_in_10km'] ?? null,
            'population_in_50km_thousands' => $population['population_in_50km'] ?? null,
            'from' => $population['from'] ?? null,
        ]);
    }

    /**
     * Bulk create StationPopulation
     *
     * @param  array  $populations
     * @param  Station  $station
     * @return void
     */
    public function bulkCreate(array $populations, Station $station): void
    {
        foreach ($populations as $population) {
            $this->createNew($population, $station);
        }
    }

    /**
     * Sync StationPopulation with Station
     *
     * @param  array  $stationPopulations
     * @param  Station  $station
     * @return void
     */
    public function sync(array $stationPopulations, Station $station): void
    {
        $collection = collect($stationPopulations);
        $withIds = $collection->filter(fn ($v) => collect($v)->has('id'));
        $withoutIds = $collection->reject(fn ($v) => collect($v)->has('id'));
        $ids = $withIds->pluck('id');

        $withoutIds->each(function ($stationPopulation) use ($station, $ids) {
            $newStationPopulation = $this->createNew($stationPopulation, $station);
            $ids->push($newStationPopulation->id);
        });

        $withIds->each(function ($value) {
            /** @var StationPopulation $stationPopulation */
            $stationPopulation = StationPopulation::find($value['id']);
            $stationPopulation->from = $value['from'] ?? $stationPopulation->from;
            $stationPopulation->to = $value['to'] ?? $stationPopulation->to;
            $stationPopulation->population_in_10km_thousands = $value['population_in_10km'] ?? $stationPopulation->population_in_10km_thousands;
            $stationPopulation->population_in_50km_thousands = $value['population_in_50km'] ?? $stationPopulation->population_in_50km_thousands;
            $stationPopulation->save();
        });
        $station->stationPopulations()->whereNotIn('id', $ids->toArray())->delete();
    }
}
