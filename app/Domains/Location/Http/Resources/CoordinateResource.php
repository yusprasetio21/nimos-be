<?php

declare(strict_types=1);

namespace App\Domains\Location\Http\Resources;

use App\Domains\UnitType\Http\Resources\GeopositioningMethodResource;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin \App\Domains\Location\Models\Coordinate\Coordinate
 */
class CoordinateResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     */
    public function toArray($request)
    {
        $this->loadMissing('geopositioningMethod');

        return [
            'id' => $this->id,
            'latitude' => $this->geo_location->getLat(),
            'longitude' => $this->geo_location->getLng(),
            'elevation' => $this->elevation,
            'geopositioning_method' => new GeopositioningMethodResource($this->geopositioningMethod),
            'from' => empty($this->from) ? null : date_format($this->from, 'Y-m-d'),
            // 'to' => empty($this->to) ? null : date_format($this->to, 'Y-m-d'),
        ];
    }
}
