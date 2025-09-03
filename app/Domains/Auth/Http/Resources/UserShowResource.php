<?php

declare(strict_types=1);

namespace App\Domains\Auth\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin \App\Domains\Auth\Models\User\User
 */
class UserShowResource extends JsonResource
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
            'name' => $this->name,
            'email' => $this->email,
            'email_organization' => $this->email_organization,
            'phone' => $this->whenLoaded('phone', function () {
                if ($this->phone !== null) {
                    /** @var \App\Domains\Reference\Models\Phone\Phone $phone */
                    $phone = $this->phone;

                    return $phone->number;
                }
            }),
            'category' => $this->category,
            'organization' => $this->whenLoaded('organization'),
            'is_active' => $this->is_active,
            'roles' => $this->whenLoaded('roles'),
            'document' => $this->getMedia('user_document')->toArray(),
        ];
    }
}
