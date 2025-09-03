<?php

declare(strict_types=1);

namespace App\Domains\Station\Http\Resources;

use App\Domains\UnitType\Http\Resources\ProgramTypeResource;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin \App\Domains\Station\Models\Program\Program
 */
class ProgramResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     */
    public function toArray($request)
    {
        $this->loadMissing('programType', 'programStatuses');

        return [
            'id' => $this->id,
            'program_specific_identifier' => $this->program_specific_identifier,
            'program_type' => new ProgramTypeResource($this->whenLoaded('programType')),
            'declared_statuses' => ProgramStatusResource::collection($this->whenLoaded('programStatuses')),
        ];
    }
}
