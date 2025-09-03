<?php

declare(strict_types=1);

namespace App\Domains\Station\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin \App\Domains\Auth\Models\User\User
 */
class StationContactResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     */
    public function toArray($request)
    {
        $this->loadMissing('contact', 'phone');

        return [
            'id' => $this->id,
            'name' => $this->name,
            'category' => $this->category->toString(),
            'email' => $this->email,
            'email_organization' => $this->email_organization,
            'organization' => $this->whenLoaded('organization'),
            'phone' => $this->whenLoaded('phone', function () {
                if ($this->phone !== null) {
                    /** @var \App\Domains\Reference\Models\Phone\Phone $phone */
                    $phone = $this->phone;

                    return $phone->number;
                }
            }),
            'station_roles' => $this->whenLoaded('contact', function () {
                if ($this->contact !== null) {
                    /** @var \App\Domains\Reference\Models\Contact\Contact $contact */
                    $contact = $this->contact;

                    /** @var string $additionalInformation */
                    $additionalInformation = $contact->additional_information;

                    return json_decode($additionalInformation)->station_roles;
                }
            }),
        ];
    }
}
