<?php

declare(strict_types=1);

namespace App\Domains\Station\Http\Resources;

use App\Domains\Location\Http\Resources\CoordinateResource;
use App\Domains\UnitType\Http\Resources\InstrumentModelResource;
use App\Domains\UnitType\Http\Resources\InstrumentOperatingStatusResource;
use App\Domains\UnitType\Http\Resources\ManufacturerResource;
use App\Domains\UnitType\Http\Resources\ObservingMethodResource;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin \App\Domains\Station\Models\Instrument\Instrument
 */
class InstrumentResource extends JsonResource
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
            // 'deployment_id',
            'manufacturer' => new ManufacturerResource($this->whenLoaded('manufacturer')),
            'instrument_model' => new InstrumentModelResource($this->whenLoaded('instrumentModel')),
            'serial_number' => $this->serial_number,
            'observing_method' => new ObservingMethodResource($this->whenLoaded('observingMethod')),
            'method_details' => $this->method_details,
            'method_comments' => $this->method_comments,
            'coordinates' => CoordinateResource::collection($this->whenLoaded('coordinates')),
            'operating_statuses' => InstrumentOperatingStatusResource::collection($this->whenLoaded('operatingStatuses')),
            'firmware_version' => $this->firmware_version,
            'instrument_specifications' => $this->specifications,
            'observation_frequency_and_polarization' => ObservationPolarizationFrequencyResource::collection($this->whenLoaded('observationPolarizationFrequencies')),
            'telecommunication_frequencies' => TelecommunicationFrequencyResource::collection($this->whenLoaded('telecommunicationFrequencies')),
            'comments' => $this->comments,
            'maintenance_logbooks' => MaintenanceLogbookResource::collection($this->whenLoaded('maintenanceLogbooks')),
            'quality_assurance_logbooks' => QualityAssuranceLogbookResource::collection($this->whenLoaded('qualityAssuranceLogbooks')),
        ];
    }
}
