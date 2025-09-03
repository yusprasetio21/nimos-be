<?php

declare(strict_types=1);

namespace App\Domains\Station\Http\Resources;

use App\Domains\UnitType\Http\Resources\SurfaceCoverClassificationResource;
use App\Domains\UnitType\Http\Resources\SurfaceCoverTypeResource;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin \App\Domains\Station\Models\StationSurfaceCover\StationSurfaceCover
 */
class StationSurfaceCoverResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     */
    public function toArray($request)
    {
        $this->loadMissing('surfaceCoverClassification', 'surfaceCoverType');

        return [
            'id' => $this->id,
            'from' => empty($this->from) ? null : date_format($this->from, 'Y-m-d'),
            'to' => $this->when($this->to !== null, $this->to),
            'surface_cover_classification' => new SurfaceCoverClassificationResource($this->whenLoaded('surfaceCoverClassification')),
            'surface_cover_type' => new SurfaceCoverTypeResource($this->whenLoaded('surfaceCoverType')),
        ];
    }
}
