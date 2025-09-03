<?php

declare(strict_types=1);

namespace App\Domains\Station\Http\Resources;

use App\Domains\Reference\Http\Resources\OrganizationListResource;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin \App\Domains\Station\Models\MaintenanceLogbook\MaintenanceLogbook
 */
class MaintenanceLogbookResource extends JsonResource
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
            'maintenanceParty',
        );

        return [
            // 'instrument_id',
            'maintenance_date' => $this->maintenance_date,
            'maintenance_party' => new OrganizationListResource($this->whenLoaded('maintenanceParty')),
            'individual' => $this->individual,
            'description' => $this->description,
            'author' => $this->author,
            'documentation_url' => $this->documentation_url,
        ];
    }
}
