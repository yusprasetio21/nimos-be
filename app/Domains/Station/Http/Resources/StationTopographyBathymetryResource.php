<?php

declare(strict_types=1);

namespace App\Domains\Station\Http\Resources;

use App\Domains\UnitType\Http\Resources\AltitudeDepthResource;
use App\Domains\UnitType\Http\Resources\LocalTopographyResource;
use App\Domains\UnitType\Http\Resources\RelativeElevationResource;
use App\Domains\UnitType\Http\Resources\TopographicContextResource;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin \App\Domains\Station\Models\StationTopographyBathymetry\StationTopographyBathymetry
 */
class StationTopographyBathymetryResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     */
    public function toArray($request)
    {
        $this->loadMissing('localTopography', 'relativeElevation', 'altitudeDepth', 'topographicContext');

        return [
            'id' => $this->id,
            'from' => empty($this->from) ? null : date_format($this->from, 'Y-m-d'),
            'to' => $this->when($this->to !== null, $this->to),
            // 'station' => $this->whenLoaded('station', new StationShowResource($this->station), []),
            'local_topograhy' => $this->whenLoaded('localTopography', new LocalTopographyResource($this->localTopography)),
            'relative_elevation' => $this->whenLoaded('relativeElevation', new RelativeElevationResource($this->relativeElevation)),
            'altitude_depth' => $this->whenLoaded('altitudeDepth', new AltitudeDepthResource($this->altitudeDepth)),
            'topographic_context' => $this->whenLoaded('topographicContext', new TopographicContextResource($this->topographicContext)),
        ];
    }
}
