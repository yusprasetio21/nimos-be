<?php

declare(strict_types=1);

namespace App\Domains\Station\Http\Resources;

use App\Domains\Auth\Http\Resources\UserListResource;
use App\Domains\Reference\Http\Resources\OrganizationListResource;
use App\Domains\UnitType\Http\Resources\ApplicationAreaResource;
use App\Domains\UnitType\Http\Resources\DataCentreResource;
use App\Domains\UnitType\Http\Resources\DataCommunicationMethodResource;
use App\Domains\UnitType\Http\Resources\ExposureResource;
use App\Domains\UnitType\Http\Resources\ReferenceSurfaceTypeResource;
use App\Domains\UnitType\Http\Resources\RepresentativenessResource;
use App\Domains\UnitType\Http\Resources\SourceOfObservationResource;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin \App\Domains\Station\Models\Deployment\Deployment
 */
class DeploymentResource extends JsonResource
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
            'sourceOfObservation',
            'referenceSurfaceType',
            'applicationAreas',
            'exposure',
            'representativeness',
            'measurementLeader',
            'organization',
            'dataUrls',
            'dataCentre',
            'dataCommunicationMethod',
            'media',
            'instrument',
            'dataGenerations',
        );

        return [
            'id' => $this->id,
            'from' => empty($this->from) ? null : date_format($this->from, 'Y-m-d'),
            'to' => empty($this->to) ? null : date_format($this->to, 'Y-m-d'),
            // 'observation' => $this->whenLoaded('observation'),
            'source_of_observation' => new SourceOfObservationResource($this->whenLoaded('sourceOfObservation')),
            'distance_from_reference_surface' => $this->distance,
            'reference_surface_type' => new ReferenceSurfaceTypeResource($this->whenLoaded('referenceSurfaceType')),
            'application_areas' => ApplicationAreaResource::collection($this->whenLoaded('applicationAreas')),
            'exposure' => new ExposureResource($this->whenLoaded('exposure')),
            'configuration' => $this->configuration ?? null,
            'representativeness' => new RepresentativenessResource($this->whenLoaded('representativeness')),
            'measurement_leader' => new UserListResource($this->whenLoaded('measurementLeader')),
            'organization' => new OrganizationListResource($this->whenLoaded('organization')),
            'is_near_real_time' => (int) $this->is_near_real_time,
            'near_real_time_url' => $this->near_real_time_url,
            'data_urls' => DataUrlResource::collection($this->whenLoaded('dataUrls')),
            'data_centre' => new DataCentreResource($this->whenLoaded('dataCentre')),
            'data_communication_method' => new DataCommunicationMethodResource($this->whenLoaded('dataCommunicationMethod')),
            'qaqc_schedule' => $this->qaqc_schedule,
            'maintenance_schedule' => $this->maintenance_schedule,
            'is_certified_observation' => (int) $this->is_certified_observation,
            'comments' => $this->comments,
            'photos' => $this->getMedia('deployment_photos')->toArray(),
            'instrument' => new InstrumentResource($this->whenLoaded('instrument')),
            'data_generation' => DataGenerationResource::collection($this->whenLoaded('dataGenerations')),
        ];
    }
}
