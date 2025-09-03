<?php

namespace App\Domains\Station\Listeners;

use App\Domains\Auth\Models\User\User;
use App\Domains\Reference\Models\Organization\Organization;
use App\Domains\Station\Events\StationSaved;
use App\Domains\Station\Events\StationUpdated;
use App\Domains\Station\Models\Station\Station;
use App\Domains\Station\Models\Station\StationSupervisingOrganization;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class AssignStationToPic implements ShouldQueue, ShouldBeUnique
{
    use InteractsWithQueue;

    public bool $afterCommit = true;

    /**
     * Handle the event.
     *
     * @param  StationSaved|StationUpdated  $event
     * @return void
     */
    public function handle(StationSaved|StationUpdated $event)
    {
        /** @var Station $station */
        $station = $event->station;

        /** @var ?StationSupervisingOrganization $stationSupervisingOrganization */
        $stationSupervisingOrganization = $station->stationSupervisingOrganizations->first();

        /** @var ?Organization $organization */
        $organization = $stationSupervisingOrganization?->organization;

        if (! empty($organization) && $organization->has_pic_user) {
            /** @var User $pic */
            $pic = $organization->users->filter(fn ($user) => $user->hasRole('pic'))->first();
            $station->users()->sync([$pic->id], false);
        }
    }
}
