<?php

declare(strict_types=1);

namespace App\Domains\Station\Services;

use App\Domains\Station\Models\Station\Station;
use App\Domains\Station\Models\StationTopographyBathymetry\StationTopographyBathymetry;

class StationTopographyBathymetryService
{
    /**
     * Create new StationTopographyBathymetry
     *
     * @param  array  $topographyBathymetry
     * @param  Station  $station
     * @return StationTopographyBathymetry
     */
    public function createNew(array $topographyBathymetry, Station $station): StationTopographyBathymetry
    {
        return StationTopographyBathymetry::create([
            'station_id' => $station->id,
            'local_topography_id' => $topographyBathymetry['local_topography_id'] ?? null,
            'relative_elevation_id' => $topographyBathymetry['relative_elevation_id'] ?? null,
            'topographic_context_id' => $topographyBathymetry['topographic_context_id'] ?? null,
            'altitude_depth_id' => $topographyBathymetry['altitude_depth_id'] ?? null,
            'from' => $topographyBathymetry['from'] ?? null,
        ]);
    }

    /**
     * Bulk create StationTopographyBathymetry
     *
     * @param  array  $topographyBathymetries
     * @param  Station  $station
     * @return void
     */
    public function bulkCreate(array $topographyBathymetries, Station $station): void
    {
        foreach ($topographyBathymetries as $topographyBathymetry) {
            $this->createNew($topographyBathymetry, $station);
        }
    }

    /**
     * Sync StationTopographyBathymetry with Station
     *
     * @param  array  $stationTopographyBathymetries
     * @param  Station  $station
     * @return void
     */
    public function sync(array $stationTopographyBathymetries, Station $station): void
    {
        $collection = collect($stationTopographyBathymetries);
        $withIds = $collection->filter(fn ($v) => collect($v)->has('id'));
        $withoutIds = $collection->reject(fn ($v) => collect($v)->has('id'));
        $ids = $withIds->pluck('id');

        $withoutIds->each(function ($stationTopographyBathymetry) use ($station, $ids) {
            $newStationTopographyBathymetry = $this->createNew($stationTopographyBathymetry, $station);
            $ids->push($newStationTopographyBathymetry->id);
        });

        $withIds->each(function ($value) {
            /** @var StationTopographyBathymetry $stationTopographyBathymetry */
            $stationTopographyBathymetry = StationTopographyBathymetry::find($value['id']);
            $stationTopographyBathymetry->from = $value['from'] ?? $stationTopographyBathymetry->from;
            $stationTopographyBathymetry->to = $value['to'] ?? $stationTopographyBathymetry->to;
            $stationTopographyBathymetry->local_topography_id = $value['local_topography_id'] ?? $stationTopographyBathymetry->local_topography_id;
            $stationTopographyBathymetry->relative_elevation_id = $value['relative_elevation_id'] ?? $stationTopographyBathymetry->relative_elevation_id;
            $stationTopographyBathymetry->altitude_depth_id = $value['altitude_depth_id'] ?? $stationTopographyBathymetry->altitude_depth_id;
            $stationTopographyBathymetry->topographic_context_id = $value['topographic_context_id'] ?? $stationTopographyBathymetry->topographic_context_id;
            $stationTopographyBathymetry->save();
        });
        $station->stationTopographyBathymetries()->whereNotIn('id', $ids->toArray())->delete();
    }
}
