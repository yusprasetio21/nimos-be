<?php

declare(strict_types=1);

namespace App\Domains\Station\Http\Resources;

use App\Domains\Auth\Http\Resources\UserShowResource;
use App\Domains\Location\Http\Resources\CoordinateResource;
use App\Domains\Location\Models\Coordinate\Coordinate;
use App\Domains\UnitType\Http\Resources\StationTypeResource;
use App\Domains\UnitType\Http\Resources\UsageTypeResource;
use App\Domains\UnitType\Http\Resources\WmoRegionTypeResource;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin \App\Domains\Station\Models\Station\Station
 */
class StationListResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     */
    public function toArray($request)
    {
        /** @var Coordinate $coordinate */
        $coordinate = $this->coordinate;

        return [
            'id' => $this->id,
            'name' => $this->name,
            'date_established' => empty($this->date_established) ? null : date_format($this->date_established, 'Y-m-d'),
            'date_closed' => $this->date_closed,
            'identifier' => $this->identifier,
            'station_type' => new StationTypeResource($this->whenLoaded('stationType')),
            'wigos_id' => $this->wigos_id,
            'wmo_region_type' => new WmoRegionTypeResource($this->whenLoaded('wmoRegionType')),
            'station_url' => $this->station_url,
            'other_url' => $this->other_url,
            'created_at' => $this->created_at,
            'created_by' => new UserShowResource($this->whenLoaded('createdBy')),
            'updated_at' => $this->updated_at,
            'updated_by' => new UserShowResource($this->whenLoaded('updatedBy')),
            'users' => $this->whenLoaded('users'),
            'usage_type' => new UsageTypeResource($this->whenLoaded('usageType')),
            'province' => $this->whenLoaded('province'),
            'supervising_organizations' => $this->whenLoaded('stationSupervisingOrganizations'),
            'supervising_organizations_count' => $this->whenCounted('station_supervising_organizations'),
            'observations' => ObservationResource::collection($this->whenLoaded('observations')),
            'coordinate' => new CoordinateResource($this->whenLoaded('coordinate')),
            'max_level_of_exposure' => $this->whenAppended('max_level_of_exposure'),
        ];
    }
}
