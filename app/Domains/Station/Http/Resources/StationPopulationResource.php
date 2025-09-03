<?php

declare(strict_types=1);

namespace App\Domains\Station\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin \App\Domains\Station\Models\StationPopulation\StationPopulation
 */
class StationPopulationResource extends JsonResource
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
            'from' => empty($this->from) ? null : date_format($this->from, 'Y-m-d'),
            'to' => empty($this->to) ? null : date_format($this->to, 'Y-m-d'),
            'population_in_10km' => $this->population_in_10km_thousands,
            'population_in_50km' => $this->population_in_50km_thousands,
        ];
    }
}
