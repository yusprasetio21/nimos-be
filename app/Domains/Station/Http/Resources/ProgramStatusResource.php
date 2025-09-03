<?php

declare(strict_types=1);

namespace App\Domains\Station\Http\Resources;

use App\Domains\UnitType\Models\DeclaredStatus\DeclaredStatus;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin \App\Domains\Station\Models\ProgramStatus\ProgramStatus
 */
class ProgramStatusResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     */
    public function toArray($request)
    {
        $this->loadMissing('declaredStatus');

        /** @var DeclaredStatus $declaredStatus */
        $declaredStatus = $this->declaredStatus;

        return [
            'id' => $this->id,
            'declared_status_id' => $declaredStatus->id,
            'declared_status_name' => $declaredStatus->name,
            'from' => empty($this->from) ? null : date_format($this->from, 'Y-m-d'),
            'to' => empty($this->to) ? null : date_format($this->to, 'Y-m-d'),
        ];
    }
}
