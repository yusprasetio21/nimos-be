<?php

declare(strict_types=1);

namespace App\Domains\Station\Http\Resources;

use App\Domains\UnitType\Http\Resources\DataFormatResource;
use App\Domains\UnitType\Http\Resources\DataPolicyResource;
use App\Domains\UnitType\Http\Resources\LevelOfDataResource;
use App\Domains\UnitType\Http\Resources\MeasurementUnitResource;
use App\Domains\UnitType\Http\Resources\QualityFlagSystemResource;
use App\Domains\UnitType\Http\Resources\ReferenceTimeResource;
use App\Domains\UnitType\Http\Resources\TimestampMeaningResource;
use App\Domains\UnitType\Models\IntervalUnit\IntervalUnit;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin \App\Domains\Station\Models\Reporting\Reporting
 */
class ReportingResource extends JsonResource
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
            'measurementUnit',
            'dataPolicy',
            'timelinessUnit',
            'levelOfdata',
            'dataFormat',
            'referenceTime',
            'qualityFlagsystem',
            'timestampMeaning',
        );

        /** @var IntervalUnit|null $timelinessUnit */
        $timelinessUnit = $this->timelinessUnit;

        return [
            'schedule' => $this->schedule,
            'observation_count' => $this->observation_count,
            'measurement_unit' => new MeasurementUnitResource($this->whenLoaded('measurementUnit')),
            'data_policy' => new DataPolicyResource($this->whenLoaded('dataPolicy')),
            'spatial_reporting_interval' => $this->spatial_reporting_interval,
            'timeliness' => $this->timeliness,
            'timeliness_unit' => $this->whenLoaded('timelinessUnit', ['id' => $timelinessUnit?->id]),
            'numerical_resolution' => $this->numerical_resolution,
            'level_of_data' => new LevelOfDataResource($this->whenLoaded('levelOfdata')),
            'data_format' => new DataFormatResource($this->whenLoaded('dataFormat')),
            'data_format_version' => $this->data_format_version,
            'reference_datum' => $this->reference_datum,
            'reference_time' => new ReferenceTimeResource($this->whenLoaded('referenceTime')),
            'is_traceable' => (int) $this->is_traceable,
            'quality_flag_system' => new QualityFlagSystemResource($this->whenLoaded('qualityFlagsystem')),
            'is_primary' => (int) $this->is_primary,
            'timestamp_meaning' => new TimestampMeaningResource($this->whenLoaded('timestampMeaning')),
            'attribution' => $this->attribution,
        ];
    }
}
