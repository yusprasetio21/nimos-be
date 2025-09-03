<?php

declare(strict_types=1);

namespace App\Domains\Reference\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin \App\Domains\Reference\Models\Organization\Organization
 */
class OrganizationListResource extends JsonResource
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
            'long_name' => $this->long_name,
            'short_name' => $this->short_name,
            'url' => $this->url,
            'phone' => $this->whenLoaded('phone', function () {
                if ($this->phone !== null) {
                    /** @var \App\Domains\Reference\Models\Phone\Phone $phone */
                    $phone = $this->phone;

                    return $phone->number;
                }
            }),
            'contact' => $this->whenLoaded('contact'),
            'address' => $this->whenLoaded('address', function () {
                if ($this->address !== null) {
                    /** @var \App\Domains\Location\Models\Address\Address $address */
                    $address = $this->address;

                    return $address->address;
                }
            }),
            'country_id' => $this->country_id,
            'is_oscar' => $this->is_oscar,
            'category' => $this->category,
            'is_active' => $this->is_active,
        ];
    }
}
