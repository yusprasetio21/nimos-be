<?php

declare(strict_types=1);

namespace App\Domains\Station\Http\Resources;

use App\Domains\UnitType\Http\Resources\ApplicationAreaShowResource;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin \App\Domains\Station\Models\Deployment\Deployment
 */
class DeploymentShowResource extends JsonResource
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
            'applicationAreas',
            'dataUrls',
            'media',
            'instrument',
            'dataGenerations',
        );

        return [
            'id' => $this->id,
            'from' => empty($this->from) ? null : date_format($this->from, 'Y-m-d'),
            'to' => empty($this->to) ? null : date_format($this->to, 'Y-m-d'),
            'source_of_observation_id' => $this->source_of_observation_id,
            'distance_from_reference_surface' => $this->distance,
            'reference_surface_type_id' => $this->reference_surface_type_id,
            'application_areas' => ApplicationAreaShowResource::collection($this->whenLoaded('applicationAreas')),
            'exposure_id' => $this->exposure_id,
            'configuration' => $this->configuration,
            'representativeness_id' => $this->representativeness_id,
            'measurement_leader' => $this->measurement_leader,
            'organization_id' => $this->organization_id,
            'is_near_real_time' => (int) $this->is_near_real_time,
            'near_real_time_url' => $this->near_real_time_url,
            'data_urls' => $this->whenLoaded('dataUrls', $this->dataUrls->map(fn ($q) => ['id' => $q->id, 'url' => $q->url])),
            'data_centre_id' => $this->data_centre_id,
            'data_communication_method_id' => $this->data_communication_method_id,
            'qaqc_schedule' => $this->qaqc_schedule,
            'maintenance_schedule' => $this->maintenance_schedule,
            'is_certified_observation' => (int) $this->is_certified_observation,
            'comments' => $this->comments,
            'photos' => $this->getMedia('this_photos'),
            'instrument' => new InstrumentShowResource($this->whenLoaded('instrument')),
            'data_generation' => DataGenerationShowResource::collection($this->whenLoaded('dataGenerations')),
        ];
    }
}
