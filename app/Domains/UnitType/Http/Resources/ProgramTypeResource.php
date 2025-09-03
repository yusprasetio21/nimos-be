<?php

declare(strict_types=1);

namespace App\Domains\UnitType\Http\Resources;

use App\Domains\Location\Models\Country\Country;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin \App\Domains\UnitType\Models\ProgramType\ProgramType
 */
class ProgramTypeResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     */
    public function toArray($request)
    {
        $this->loadMissing('country');

        /** @var Country $country */
        $country = $this->country;

        return [
            'id' => $this->id,
            'text' => $this->text,
            'children' => ProgramTypeResource::collection($this->whenLoaded('children')),
            'country_name' => $this->whenLoaded('country', $country->nicename, ''),
            'country_id' => $this->whenLoaded('country', $country->id, ''),
            'definition' => $this->definition,
            'state' => $this->state,
        ];
    }
}
