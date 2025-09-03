<?php

declare(strict_types=1);

namespace App\Domains\Station\Services;

use App\Domains\Station\Models\Station\Station;
use App\Domains\Station\Models\StationSurfaceCover\StationSurfaceCover;
use App\Domains\UnitType\Models\SurfaceCoverClassification\SurfaceCoverClassification;
use App\Domains\UnitType\Models\SurfaceCoverType\SurfaceCoverType;

class StationSurfaceCoverService
{
    /**
     * Create new StationSurfaceCover
     *
     * @param  array  $surfaceCover
     * @param  Station  $station
     * @return StationSurfaceCover
     */
    public function createNew(array $surfaceCover, Station $station): StationSurfaceCover
    {
        /** @var SurfaceCoverType $surfaceCoverType */
        $surfaceCoverType = SurfaceCoverType::find($surfaceCover['surface_cover_id']);

        /** @var SurfaceCoverClassification $surfaceCoverClassification */
        $surfaceCoverClassification = $surfaceCoverType->surfaceCoverClassification;

        $stationSurfaceCover = StationSurfaceCover::create([
            'surface_cover_classification_id' => $surfaceCoverClassification->id,
            'surface_cover_type_id' => $surfaceCoverType->id,
            'station_id' => $station->id,
            'from' => $surfaceCover['from'] ?? null,
        ]);

        return $stationSurfaceCover;
    }

    /**
     * Bulk create StationSurfaceCover
     *
     * @param  array  $surfaceCovers
     * @param  Station  $station
     * @return void
     */
    public function bulkCreate(array $surfaceCovers, Station $station): void
    {
        foreach ($surfaceCovers as $surfaceCover) {
            $this->createNew($surfaceCover, $station);
        }
    }

    /**
     * Sync StationSurfaceCover with Station
     *
     * @param  array  $stationSurfaceCovers
     * @param  Station  $station
     * @return void
     */
    public function sync(array $stationSurfaceCovers, Station $station): void
    {
        $collection = collect($stationSurfaceCovers);
        $withIds = $collection->filter(fn ($v) => collect($v)->has('id'));
        $withoutIds = $collection->reject(fn ($v) => collect($v)->has('id'));
        $ids = $withIds->pluck('id');

        $withoutIds->each(function ($stationSurfaceCover) use ($station, $ids) {
            $newStationSurfaceCover = $this->createNew($stationSurfaceCover, $station);
            $ids->push($newStationSurfaceCover->id);
        });

        $withIds->each(function ($value) {
            /** @var StationSurfaceCover $stationSurfaceCover */
            $stationSurfaceCover = StationSurfaceCover::find($value['id']);
            $stationSurfaceCover->from = $value['from'] ?? $stationSurfaceCover->from;
            $stationSurfaceCover->to = $value['to'] ?? $stationSurfaceCover->to;
            $stationSurfaceCover->surface_cover_classification_id = $value['surface_cover_classification_id'] ?? $stationSurfaceCover->surface_cover_classification_id;
            $stationSurfaceCover->surface_cover_type_id = $value['surface_cover_id'] ?? $stationSurfaceCover->surface_cover_type_id;
            $stationSurfaceCover->save();
        });
        $station->stationSurfaceCovers()->whereNotIn('id', $ids->toArray())->delete();
    }
}
