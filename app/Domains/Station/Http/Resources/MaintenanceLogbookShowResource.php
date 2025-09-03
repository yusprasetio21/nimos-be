<?php

declare(strict_types=1);

namespace App\Domains\Station\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin \App\Domains\Station\Models\MaintenanceLogbook\MaintenanceLogbook
 */
class MaintenanceLogbookShowResource extends JsonResource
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
            'maintenance_date' => $this->maintenance_date,
            'maintenance_party' => $this->maintenance_party,
            'individual' => $this->individual,
            'description' => $this->description,
            'author' => $this->author,
            'documentation_url' => $this->documentation_url,
        ];
    }
}
