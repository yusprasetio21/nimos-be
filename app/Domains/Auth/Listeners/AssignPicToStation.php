<?php

namespace App\Domains\Auth\Listeners;

use App\Domains\Auth\Events\UserSaved;
use App\Domains\Auth\Events\UserUpdated;
use App\Domains\Auth\Models\User\User;
use App\Domains\Reference\Models\Organization\Organization;
use App\Domains\Station\Models\Station\Station;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class AssignPicToStation implements ShouldQueue, ShouldBeUnique
{
    use InteractsWithQueue;

    public bool $afterCommit = true;

    /**
     * Handle the event.
     *
     * @param  UserSaved|UserUpdated  $event
     * @return void
     */
    public function handle(UserSaved|UserUpdated $event)
    {
        /** @var User $user */
        $user = $event->user;

        if ($user->hasRole('pic')) {
            /** @var Organization $organization */
            $organization = $user->organization;

            if ($organization->has_station) {
                $organization->stationSupervisingOrganizations->load('station')->each(function ($pivot) use ($user) {
                    /** @var Station $station */
                    $station = $pivot->station;
                    $station->users()->sync([$user->id]);
                });
            }
        }
    }
}
