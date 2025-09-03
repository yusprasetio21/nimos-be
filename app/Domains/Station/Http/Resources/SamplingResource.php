<?php

declare(strict_types=1);

namespace App\Domains\Station\Http\Resources;

use App\Domains\UnitType\Http\Resources\SampleTreatmentResource;
use App\Domains\UnitType\Http\Resources\SamplingProcedureResource;
use App\Domains\UnitType\Http\Resources\SamplingStrategyResource;
use App\Domains\UnitType\Models\IntervalUnit\IntervalUnit;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin \App\Domains\Station\Models\Sampling\Sampling
 */
class SamplingResource extends JsonResource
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
            'samplingStrategy',
            'intervalUnit',
            'periodUnit',
            'samplingProcedure',
            'sampleTreatment',
        );

        /** @var IntervalUnit $intervalUnit */
        $intervalUnit = $this->intervalUnit;

        /** @var IntervalUnit $periodUnit */
        $periodUnit = $this->periodUnit;

        return [
            'sampling_strategy' => new SamplingStrategyResource($this->whenLoaded('samplingStrategy')),
            'sampling_interval' => $this->interval,
            'sampling_interval_unit' => $this->whenLoaded('intervalUnit', ! is_null($intervalUnit) ? ['id' => $intervalUnit->id] : null),
            'sampling_period' => $this->period,
            'sampling_period_unit' => $this->whenLoaded('periodUnit', ! is_null($periodUnit) ? ['id' => $periodUnit->id] : null),
            'spatial_sampling_resolution' => $this->spatial_sampling_resolution,
            'sampling_procedure' => new SamplingProcedureResource($this->whenLoaded('samplingProcedure')),
            'sampling_procedure_description' => $this->sampling_procedure_description,
            'sample_treatment' => new SampleTreatmentResource($this->whenLoaded('sampleTreatment')),
        ];
    }
}
