<?php

declare(strict_types=1);

namespace App\Domains\UnitType\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin \App\Domains\UnitType\Models\Manufacturer\Manufacturer
 */
class ManufacturerResource extends JsonResource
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
            'notation' => $this->notation,
            'name' => $this->name,
            'description' => $this->description,
            'instrument_models' => InstrumentModelResource::collection($this->whenLoaded('instrumentModels')),
            'instruments' => $this->whenLoaded('instruments'),
            'observations' => $this->whenLoaded('observations'),
            'deployments' => $this->whenLoaded('deployments'),
            'stations' => $this->whenLoaded('stations'),
        ];
    }
}
