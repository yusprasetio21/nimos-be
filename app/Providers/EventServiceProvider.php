<?php

namespace App\Providers;

use App\Domains\Auth\Events\AdminGeneratedUser;
use App\Domains\Auth\Events\UserSaved;
use App\Domains\Auth\Events\UserUpdated;
use App\Domains\Auth\Listeners\AssignPicToStation;
use App\Domains\Auth\Listeners\SendPasswordGeneratedEmail;
use App\Domains\Location\Events\AddressSaved;
use App\Domains\Location\Events\AddressUpdated;
use App\Domains\Location\Listeners\AddCityDistrictToAddress;
use App\Domains\Station\Events\StationSaved;
use App\Domains\Station\Events\StationUpdated;
use App\Domains\Station\Listeners\AssignStationToPic;
use App\Domains\Station\Listeners\ProcessStationProgress;
use Illuminate\Auth\Events\Registered;
use Illuminate\Auth\Listeners\SendEmailVerificationNotification;
use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Event;

class EventServiceProvider extends ServiceProvider
{
    /**
     * The event listener mappings for the application.
     *
     * @var array
     */
    protected $listen = [
        Registered::class => [
            SendEmailVerificationNotification::class,
        ],
        AdminGeneratedUser::class => [
            SendPasswordGeneratedEmail::class,
        ],
        StationSaved::class => [
            ProcessStationProgress::class,
            AssignStationToPic::class,
        ],
        StationUpdated::class => [
            ProcessStationProgress::class,
            AssignStationToPic::class,
        ],
        UserSaved::class => [
            AssignPicToStation::class,
        ],
        UserUpdated::class => [
            AssignPicToStation::class,
        ],
        AddressSaved::class => [
            AddCityDistrictToAddress::class,
        ],
        AddressUpdated::class => [
            AddCityDistrictToAddress::class,
        ],
    ];

    /**
     * The model observers for your application.
     *
     * @var array
     */
    protected $observers = [
        // Model::class => [ModelObserver::class],
    ];

    /**
     * Register any events for your application.
     *
     * @return void
     */
    public function boot()
    {
        //
    }
}
