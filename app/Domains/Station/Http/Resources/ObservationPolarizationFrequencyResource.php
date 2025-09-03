<?php

declare(strict_types=1);

namespace App\Domains\Station\Http\Resources;

use App\Domains\UnitType\Http\Resources\FrequencyTypeResource;
use App\Domains\UnitType\Http\Resources\FrequencyUnitResource;
use App\Domains\UnitType\Http\Resources\PolarizationResource;
use App\Domains\UnitType\Http\Resources\TransmissionModeResource;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin \App\Domains\Station\Models\ObservationPolarizationFrequency\ObservationPolarizationFrequency
 */
class ObservationPolarizationFrequencyResource extends JsonResource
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
            'transmissionMode',
            'polarization',
        );

        return [
            // 'instrument_id',
            'frequency_type' => new FrequencyTypeResource($this->whenLoaded('frequencyType')),
            'frequency' => $this->frequency,
            'frequency_unit' => new FrequencyUnitResource($this->whenLoaded('frequencyUnit')),
            'bandwidth' => $this->bandwidth,
            'bandwidth_unit' => new FrequencyUnitResource($this->whenLoaded('bandwidthUnit')),
            'transmission_mode' => new TransmissionModeResource($this->whenLoaded('transmissionMode')),
            'polarization' => new PolarizationResource($this->whenLoaded('polarization')),
        ];
    }
}
