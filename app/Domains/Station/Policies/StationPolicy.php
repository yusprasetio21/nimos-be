<?php

declare(strict_types=1);

namespace App\Domains\Station\Policies;

use App\Domains\Auth\Models\User\User;
use App\Domains\Station\Models\Station\Station;
use Illuminate\Auth\Access\HandlesAuthorization;

class StationPolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the user can view any models.
     *
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function viewAny()
    {
        return true;
    }

    /**
     * Determine whether the user can view the model.
     *
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function view()
    {
        return true;
    }

    /**
     * Determine whether the user can create models.
     *
     * @param  \App\Domains\Auth\Models\User\User  $user
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function create(User $user)
    {
        return $user->hasPermissionTo('create station');
    }

    /**
     * Determine whether the user can update the model.
     *
     * @param  \App\Domains\Auth\Models\User\User  $user
     * @param  \App\Domains\Station\Models\Station\Station  $station
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function update(User $user, Station $station)
    {
        if ($station->users->where('id', $user->id)->count() === 0) {
            return false;
        }

        return $user->hasPermissionTo('update station');
    }

    /**
     * Determine whether the user can delete the model.
     *
     * @param  \App\Domains\Auth\Models\User\User  $user
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function delete(User $user)
    {
        return $user->hasPermissionTo('delete station');
    }
}
