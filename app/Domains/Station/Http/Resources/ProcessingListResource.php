<?php

declare(strict_types=1);

namespace App\Domains\Station\Http\Resources;

use App\Domains\Reference\Http\Resources\OrganizationListResource;
use App\Domains\Reference\Models\Organization\Organization;
use App\Domains\UnitType\Http\Resources\IntervalUnitResource;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin \App\Domains\Station\Models\Processing\Processing
 */
class ProcessingListResource extends JsonResource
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
            'intervalUnit',
            'processingCentre',
        );

        /** @var Organization|null $processingCentre */
        $processingCentre = $this->processingCentre;

        return [
            'aggregation_period' => $this->aggregation_period,
            'interval_unit' => new IntervalUnitResource($this->whenLoaded('intervalUnit')),
            'data_processing_method' => $this->data_processing_method,
            'software_version' => $this->software_version,
            'software_repository_url' => $this->software_repository_url,
            'processing_centre' => new OrganizationListResource($this->whenLoaded('processingCentre')),
        ];
    }
}
