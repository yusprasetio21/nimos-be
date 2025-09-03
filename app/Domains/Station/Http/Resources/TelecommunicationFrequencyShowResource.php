<?php

declare(strict_types=1);

namespace App\Domains\Station\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin \App\Domains\Station\Models\TelecommunicationFrequency\TelecommunicationFrequency
 */
class TelecommunicationFrequencyShowResource extends JsonResource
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
            'use_of_frequency' => $this->frequency_type_id,
            'frequency' => $this->frequency,
            'frequency_unit_id' => $this->frequency_unit_id,
            'bandwidth' => $this->bandwidth,
            'bandwidth_unit_id' => $this->bandwidth_unit_id,
        ];
    }
}
