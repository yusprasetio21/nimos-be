<?php

declare(strict_types=1);

namespace App\Domains\Station\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin \App\Domains\Station\Models\DataGeneration\DataGeneration
 */
class DataGenerationResource extends JsonResource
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
            'sampling',
            'processing',
            'reporting',
        );

        return [
            'id' => $this->id,
            // 'deployment_id',
            'from' => empty($this->from) ? null : date_format($this->from, 'Y-m-d'),
            'to' => empty($this->to) ? null : date_format($this->to, 'Y-m-d'),
            'sampling' => new SamplingListResource($this->whenLoaded('sampling')),
            'processing' => new ProcessingListResource($this->whenLoaded('processing')),
            'reporting' => new ReportingResource($this->whenLoaded('reporting')),
        ];
    }
}
