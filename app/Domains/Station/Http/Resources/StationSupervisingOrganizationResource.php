<?php

declare(strict_types=1);

namespace App\Domains\Station\Http\Resources;

use App\Domains\Reference\Http\Resources\OrganizationListResource;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin \App\Domains\Station\Models\Station\StationSupervisingOrganization
 */
class StationSupervisingOrganizationResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     */
    public function toArray($request)
    {
        $this->loadMissing('organization');

        return [
            'id' => $this->id,
            'from' => empty($this->from) ? null : date_format($this->from, 'Y-m-d'),
            'to' => $this->when($this->to !== null, $this->to),
            // 'station' => $this->whenLoaded('station', new StationShowResource($this->station), []),
            'organization' => $this->whenLoaded('organization', new OrganizationListResource($this->organization)),
        ];
    }
}
