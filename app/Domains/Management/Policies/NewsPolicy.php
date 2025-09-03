<?php

declare(strict_types=1);

namespace App\Domains\Management\Policies;

use App\Domains\Auth\Models\User\User;
use App\Domains\Management\Models\News\News;
use Illuminate\Auth\Access\HandlesAuthorization;

class NewsPolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the user can view any models.
     *
     * @param  \App\Domains\Auth\Models\User\User  $user
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function viewAny(User $user)
    {
        return true;
        // return $user->hasPermissionTo('viewAny news');
    }

    /**
     * Determine whether the user can view the model.
     *
     * @param  \App\Domains\Auth\Models\User\User  $user
     * @param  \App\Domains\Management\Models\News\News  $model
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function view(User $user, News $model)
    {
        return $user->can('view news');
    }

    /**
     * Determine whether the user can create models.
     *
     * @param  \App\Domains\Auth\Models\User\User  $user
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function create(User $user)
    {
        return $user->hasPermissionTo('create news');
    }

    /**
     * Determine whether the user can update the model.
     *
     * @param  \App\Domains\Auth\Models\User\User  $user
     * @param  \App\Domains\Management\Models\News\News  $model
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function update(User $user, News $model)
    {
        return $user->can('update news');
    }

    /**
     * Determine whether the user can delete the model.
     *
     * @param  \App\Domains\Auth\Models\User\User  $user
     * @param  \App\Domains\Management\Models\News\News  $model
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function delete(User $user, News $model)
    {
        return $user->can('delete news');
    }
}
