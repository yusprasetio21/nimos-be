<?php

namespace App\Domains\Location\Listeners;

use App\Domains\Location\Events\AddressSaved;
use App\Domains\Location\Events\AddressUpdated;
use App\Domains\Location\Models\Address\Address;
use App\Domains\Location\Models\City\City;
use App\Domains\Location\Models\District\District;
use App\Domains\Location\Models\Village\Village;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class AddCityDistrictToAddress implements ShouldQueue, ShouldBeUnique
{
    use InteractsWithQueue;

    public bool $afterCommit = true;

    /**
     * Handle the event.
     *
     * @param  AddressSaved|AddressUpdated  $event
     * @return void
     */
    public function handle(AddressSaved|AddressUpdated $event)
    {
        /** @var Address $address */
        $address = $event->address;

        /** @var Village $village */
        $village = $address->village;

        if (! empty($address->village)) {
            /** @var District $district */
            $district = $village->district;

            /** @var City $city */
            $city = $district->city;

            $address->district_id = $district->id;
            $address->city_id = $city->id;
            $address->save();
        }
    }
}
