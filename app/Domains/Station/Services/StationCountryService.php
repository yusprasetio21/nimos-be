<?php

declare(strict_types=1);

namespace App\Domains\Station\Services;

use App\Domains\Location\Models\Country\Country;
use App\Domains\Station\Models\Station\Station;
use App\Domains\Station\Models\Station\StationCountry;

class StationCountryService
{
    /**
     * Create new StationCountry
     *
     * @param  array  $stationCountry
     * @param  Station  $station
     * @return StationCountry
     */
    public function createNew(array $stationCountry, Station $station): StationCountry
    {
        /** @var Country $country */
        $country = Country::where('name', 'ilike', 'Indonesia')->first();

        return StationCountry::create([
            'country_id' => $country->id,
            'station_id' => $station->id,
            'from' => $stationCountry['from'],
        ]);
    }

    /**
     * Bulk Create StationCountry
     *
     * @param  array  $stationCountries
     * @param  Station  $station
     * @return void
     */
    public function bulkCreate(array $stationCountries, Station $station): void
    {
        foreach ($stationCountries as $stationCountry) {
            $this->createNew($stationCountry, $station);
        }
    }

    /**
     * Sync StationCountry with Station
     *
     * @param  array  $stationCountries
     * @param  Station  $station
     * @return void
     */
    public function sync(array $stationCountries, Station $station): void
    {
        $collection = collect($stationCountries);
        $withIds = $collection->filter(fn ($v) => collect($v)->has('id'));
        $withoutIds = $collection->reject(fn ($v) => collect($v)->has('id'));
        $ids = $withIds->pluck('id');

        $withoutIds->each(function ($stationCountry) use ($station, $ids) {
            $newStationCountry = $this->createNew($stationCountry, $station);
            $ids->push($newStationCountry->id);
        });

        $withIds->each(function ($value) {
            /** @var StationCountry $stationCountry */
            $stationCountry = StationCountry::find($value['id']);
            $stationCountry->from = $value['from'] ?? $stationCountry->from;
            $stationCountry->to = $value['to'] ?? $stationCountry->to;
            $stationCountry->save();
        });
        $station->stationCountries()->whereNotIn('id', $ids->toArray())->delete();
    }
}
