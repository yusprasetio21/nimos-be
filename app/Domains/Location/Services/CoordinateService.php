<?php

declare(strict_types=1);

namespace App\Domains\Location\Services;

use App\Domains\Location\Models\Coordinate\Coordinate;
use App\Domains\Station\Models\Instrument\Instrument;
use App\Domains\Station\Models\Station\Station;
use MStaack\LaravelPostgis\Geometries\Point;

class CoordinateService
{
    /**
     * Create new Coordinate
     *
     * @param  array  $coordinate
     * @param  Station | Instrument  $model
     * @return Coordinate
     */
    public function create(array $coordinate, Station|Instrument $model): Coordinate
    {
        $point = new Point(
            $coordinate['latitude'] ?? floatval(0),
            $coordinate['longitude'] ?? floatval(0),
        );

        $newCoordinate = new Coordinate([
            'geo_location' => $point,
            'elevation' => $coordinate['station_elevation'] ?? null,
            'geopositioning_method_id' => $coordinate['geopositioning_method_id'],
            'from' => $coordinate['from'] ?? null,
        ]);
        $model->coordinate()->save($newCoordinate);

        return $newCoordinate;
    }

    /**
     * Update Coordinate
     *
     * @param  array  $coordinate
     * @param  Station|Instrument  $model
     * @return Coordinate
     */
    public function update(array $coordinate, Station|Instrument $model): Coordinate
    {
        /** @var Coordinate $modelCoordinate */
        $modelCoordinate = Coordinate::find($coordinate['id']);

        $point = new Point(
            $coordinate['latitude'] ?? $modelCoordinate->geo_location?->getLat(),
            $coordinate['longitude'] ?? $modelCoordinate->geo_location?->getLng()
        );

        $modelCoordinate->geo_location = $point;
        $modelCoordinate->elevation = $coordinate['station_elevation'] ?? $modelCoordinate->elevation;
        $modelCoordinate->geopositioning_method_id = $coordinate['geopositioning_method_id'] ?? $modelCoordinate->geopositioning_method_id;
        $modelCoordinate->from = $coordinate['from'] ?? $modelCoordinate->from;
        $modelCoordinate->save();

        return $modelCoordinate;
    }

    /**
     * Sync Coordinate with Station|Instrument
     *
     * @param  array  $data
     * @param  Station|Instrument  $model
     * @return void
     */
    public function sync(array $data, Station|Instrument $model): void
    {
        $collection = collect($data);
        $withIds = $collection->filter(fn ($v) => collect($v)->has('id'));
        $withoutIds = $collection->reject(fn ($v) => collect($v)->has('id'));
        $ids = $withIds->pluck('id');

        $withoutIds->each(function ($modelAlias) use ($model, $ids) {
            if (gettype($modelAlias) == 'array') {
                $newCoordinate = $this->create($modelAlias, $model);
                $ids->push($newCoordinate->id);
            }
        });

        $withIds->each(function ($value) use ($model) {
            $this->update($value, $model);
        });
        $model->coordinates->whereNotIn('id', $ids->toArray())->each(fn ($q) => $q->delete());
    }
}
