<?php

declare(strict_types=1);

namespace App\Domains\Station\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin \App\Domains\Station\Models\Observation\Observation
 */
class ObservationShowResource extends JsonResource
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
            'programs',
            'deployments',
            'createdBy',
            'updatedBy',
        );

        return [
            'id' => $this->id,
            'observed_variable_id' => $this->observed_variable_id,
            'geometry_id' => $this->geometry_id,
            'programs' => $this->whenLoaded(
                'programs',
                $this->programs->map(fn ($program) => ['id' => $program->id]),
                []
            ),
            'observed_since' => empty($this->observed_since) ? null : date_format($this->observed_since, 'Y-m-d'),
            'observing_method_id' => $this->observing_method_id,
            'deployments' => DeploymentShowResource::collection($this->whenLoaded('deployments')),
            'created_at' => $this->created_at,
            'created_by' => $this->whenLoaded('createdBy'),
            'updated_at' => $this->updated_at,
            'updated_by' => $this->whenLoaded('updatedBy'),
        ];
    }
}
