<?php

declare(strict_types=1);

namespace App\Domains\Station\Http\Resources;

use App\Domains\UnitType\Http\Resources\ControlLocationResource;
use App\Domains\UnitType\Http\Resources\ControlStandardResource;
use App\Domains\UnitType\Http\Resources\InstrumentControlResultResource;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin \App\Domains\Station\Models\QualityAssuranceLogbook\QualityAssuranceLogbook
 */
class QualityAssuranceLogbookResource extends JsonResource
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
            'controlLocation',
            'controlStandard',
            'instrumentControlResult',
        );

        return [
            // 'instrument_id',
            'control_location' => new ControlLocationResource($this->whenLoaded('controlLocation')),
            'activity_date' => $this->activity_date,
            'control_standard' => new ControlStandardResource($this->whenLoaded('controlStandard')),
            'standard_name' => $this->standard_name,
            'standard_serial_number' => $this->standard_serial_number,
            'instrument_control_result' => new InstrumentControlResultResource($this->whenLoaded('instrumentControlResult')),
            'author' => $this->author,
            'documentation_url' => $this->documentation_url,
        ];
    }
}
