<?php

declare(strict_types=1);

namespace App\Domains\Auth\Http\Resources;

use App\Domains\Reference\Models\Organization\Organization;
use App\Domains\Reference\Models\Phone\Phone;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin \App\Domains\Auth\Models\User\User
 */
class UserListResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     */
    public function toArray($request)
    {
        /** @var Phone $phone */
        $phone = $this->phone;

        /** @var Organization $organization */
        $organization = $this->organization;

        return [
            'id' => $this->id,
            'name' => $this->name,
            'email' => $this->email,
            'email_organization' => $this->email_organization,
            'phone' => $this->whenLoaded('phone', ['number' => $phone->number]),
            'roles' => $this->whenLoaded('roles'),
            'stations' => $this->whenLoaded('stations'),
            'organization' => $this->whenLoaded('organization', ['long_name' => $organization->long_name]),
            'category' => $this->category,
            'is_active' => $this->is_active,
        ];
    }
}
