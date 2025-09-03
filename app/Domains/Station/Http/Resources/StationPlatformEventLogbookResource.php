<?php

declare(strict_types=1);

namespace App\Domains\Station\Http\Resources;

use App\Domains\UnitType\Http\Resources\PlatformEventResource;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin \App\Domains\Station\Models\StationPlatformEventLogbook\StationPlatformEventLogbook
 */
class StationPlatformEventLogbookResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     */
    public function toArray($request)
    {
        $this->loadMissing('platformEvent');

        return [
            'id' => $this->id,
            'from' => empty($this->from) ? null : date_format($this->from, 'Y-m-d'),
            'to' => empty($this->to) ? null : date_format($this->to, 'Y-m-d'),
            'description' => $this->description,
            'author' => $this->author,
            'online_reference' => $this->online_reference,
            'platform_event' => new PlatformEventResource($this->whenLoaded('platformEvent')),
        ];
    }
}
