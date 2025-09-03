<?php

declare(strict_types=1);

namespace App\Domains\Station\Http\Resources;

use App\Domains\UnitType\Http\Resources\FrequencyTypeResource;
use App\Domains\UnitType\Http\Resources\FrequencyUnitResource;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin \App\Domains\Station\Models\TelecommunicationFrequency\TelecommunicationFrequency
 */
class TelecommunicationFrequencyResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     */
    public function toArray($request)
    {
        $this->loadMissing(
            'frequencyType',
            'frequencyUnit',
            'bandwidthUnit',
        );

        return [
            // 'instrument_id',
            'frequency_type_id' => new FrequencyTypeResource($this->whenLoaded('frequencyType')),
            'frequency' => $this->frequency,
            'frequency_unit_id' => new FrequencyUnitResource($this->whenLoaded('frequencyUnit')),
            'bandwidth' => $this->bandwidth,
            'bandwidth_unit_id' => new FrequencyUnitResource($this->whenLoaded('bandwidthUnit')),
        ];
    }
}
