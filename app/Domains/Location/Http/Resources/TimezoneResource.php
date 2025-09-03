<?php

declare(strict_types=1);

namespace App\Domains\Location\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin \App\Domains\Location\Models\Timezone\Timezone
 */
class TimezoneResource extends JsonResource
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
            'abbr' => $this->abbr,
            'name' => $this->name,
            'gmt' => $this->gmt,
        ];
    }
}
