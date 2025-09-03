<?php

declare(strict_types=1);

namespace App\Domains\Location\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin \App\Domains\Location\Models\Coordinate\Coordinate
 */
class CoordinateShowResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     */
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'latitude' => $this->geo_location->getLat(),
            'longitude' => $this->geo_location->getLng(),
            'station_elevation' => $this->elevation,
            'geopositioning_method_id' => $this->geopositioning_method_id,
            'from' => empty($this->from) ? null : date_format($this->from, 'Y-m-d'),
        ];
    }
}
