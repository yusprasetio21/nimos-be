<?php

declare(strict_types=1);

namespace App\Domains\UnitType\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin \App\Domains\UnitType\Models\ObservedVariable\ObservedVariable
 */
class ObservedVariableResource extends JsonResource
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
            'text' => $this->text,
            'children' => ObservedVariableResource::collection($this->whenLoaded('children')),
        ];
    }
}
