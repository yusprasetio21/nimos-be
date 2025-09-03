<?php

declare(strict_types=1);

namespace App\Domains\Station\Http\Resources;

use App\Domains\Location\Http\Resources\CoordinateShowResource;
use App\Domains\UnitType\Http\Resources\OperatingStatusShowResource;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin \App\Domains\Station\Models\Instrument\Instrument
 */
class InstrumentShowResource extends JsonResource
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
            'manufacturer',
            'instrumentModel',
            'observingMethod',
            'coordinates',
            'observationPolarizationFrequencies',
            'telecommunicationFrequencies',
            'qualityAssuranceLogbooks',
            'maintenanceLogbooks',
            'operatingStatuses',
        );

        return [
            'id' => $this->id,
            'manufacturer_id' => $this->manufacturer_id,
            'instrument_model_id' => $this->instrument_model_id,
            'serial_number' => $this->serial_number,
            'observing_method_id' => $this->observing_method_id,
            'method_details' => $this->method_details,
            'method_comments' => $this->method_comments,
            'coordinates' => CoordinateShowResource::collection($this->whenLoaded('coordinates')),
            'operating_statuses' => OperatingStatusShowResource::collection($this->whenLoaded('operatingStatuses')),
            'firmware_version' => $this->firmware_version,
            'instrument_specifications' => ! empty($this->specifications) ? collect($this->specifications->toArray())->map(function ($item, $key) {
                if ($key === 'uncertainty_evaluation_procedure') {
                    return $item['id'];
                }

                return $item;
            })->all() : null,
            'observation_frequency_and_polarization' => ObservationPolarizationFrequencyShowResource::collection($this->whenLoaded('observationPolarizationFrequencies')),
            'telecommunication_frequencies' => TelecommunicationFrequencyShowResource::collection($this->whenLoaded('telecommunicationFrequencies')),
            'comments' => $this->comments,
            'maintenance_logbooks' => MaintenanceLogbookShowResource::collection($this->whenLoaded('maintenanceLogbooks')),
            'quality_assurance_logbooks' => QualityAssuranceLogbookShowResource::collection($this->whenLoaded('qualityAssuranceLogbooks')),
        ];
    }
}
