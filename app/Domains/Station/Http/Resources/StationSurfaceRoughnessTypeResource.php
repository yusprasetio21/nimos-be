<?php

declare(strict_types=1);

namespace App\Domains\Station\Http\Resources;

use App\Domains\UnitType\Http\Resources\SurfaceRoughnessTypeResource;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin \App\Domains\Station\Models\Station\StationSurfaceRoughnessType
 */
class StationSurfaceRoughnessTypeResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     */
    public function toArray($request)
    {
        $this->loadMissing('surfaceRoughnessType');

        return [
            'id' => $this->id,
            'from' => empty($this->from) ? null : date_format($this->from, 'Y-m-d'),
            // 'station' => $this->whenLoaded('station', new StationShowResource($this->station), []),
            'surface_roughness_type' => $this->whenLoaded('surfaceRoughnessType', new SurfaceRoughnessTypeResource($this->surfaceRoughnessType)),
        ];
    }
}
