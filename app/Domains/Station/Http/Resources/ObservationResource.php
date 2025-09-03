<?php

declare(strict_types=1);

namespace App\Domains\Station\Http\Resources;

use App\Domains\UnitType\Http\Resources\GeometryResource;
use App\Domains\UnitType\Http\Resources\ObservedVariableResource;
use App\Domains\UnitType\Http\Resources\ObservingMethodResource;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin \App\Domains\Station\Models\Observation\Observation
 */
class ObservationResource extends JsonResource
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
            'observedVariable',
            'geometry',
            'programs',
            'observingMethod',
            'deployments',
            'createdBy',
            'updatedBy',
        );

        return [
            'id' => $this->id,
            'observed_since' => empty($this->observed_since) ? null : date_format($this->observed_since, 'Y-m-d'),
            'observing_until' => empty($this->observing_until) ? null : date_format($this->observing_until, 'Y-m-d'),
            'observed_variable' => new ObservedVariableResource($this->whenLoaded('observedVariable')),
            'geometry' => new GeometryResource($this->whenLoaded('geometry')),
            'programs' => ProgramResource::collection($this->whenLoaded('programs')),
            'observing_method' => new ObservingMethodResource($this->whenLoaded('observingMethod')),
            'deployments' => DeploymentResource::collection($this->whenLoaded('deployments')),
            'created_at' => $this->created_at,
            'created_by' => $this->whenLoaded('createdBy'),
            'updated_at' => $this->updated_at,
            'updated_by' => $this->whenLoaded('updatedBy'),
        ];
    }
}
