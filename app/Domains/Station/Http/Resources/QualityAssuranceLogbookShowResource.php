<?php

declare(strict_types=1);

namespace App\Domains\Station\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin \App\Domains\Station\Models\QualityAssuranceLogbook\QualityAssuranceLogbook
 */
class QualityAssuranceLogbookShowResource extends JsonResource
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
            'location_id' => $this->control_location_id,
            'activity_date' => $this->activity_date,
            'standard_type_id' => $this->control_standard_id,
            'standard_name' => $this->standard_name,
            'standard_serial_number' => $this->standard_serial_number,
            'activity_result_id' => $this->instrument_control_result_id,
            'documentation_url' => $this->documentation_url,
            'author' => $this->author,
        ];
    }
}
