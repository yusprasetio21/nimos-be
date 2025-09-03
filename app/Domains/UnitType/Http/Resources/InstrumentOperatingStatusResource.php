<?php

declare(strict_types=1);

namespace App\Domains\UnitType\Http\Resources;

use App\Domains\UnitType\Models\OperatingStatus\OperatingStatus;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin \App\Domains\UnitType\Models\OperatingStatus\OperatingStatus
 */
class InstrumentOperatingStatusResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     */
    public function toArray($request)
    {
        /** @var OperatingStatus $operatingStatus */
        $operatingStatus = OperatingStatus::find($this->id);

        return [
            // @phpstan-ignore-next-line
            'id' => $this->pivot->id,
            'instrument_operating_status_id' => new OperatingStatusResource($operatingStatus),
            // @phpstan-ignore-next-line
            'from' => $this->pivot->from,
            // @phpstan-ignore-next-line
            'to' => $this->pivot->to,
        ];
    }
}
