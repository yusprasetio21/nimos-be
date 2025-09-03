<?php

namespace App\Domains\Auth\Events;

use Illuminate\Queue\SerializesModels;

class AdminGeneratedUser
{
    use SerializesModels;

    /**
     * The authenticated user.
     *
     * @var \App\Domains\Auth\Models\User\User
     */
    public $user;

    /**
     * @var string
     */
    public $password;

    /**
     * Create a new event instance.
     *
     * @param  \App\Domains\Auth\Models\User\User  $user
     * @param  string  $password
     * @return void
     */
    public function __construct($user, $password)
    {
        $this->user = $user;
        $this->password = $password;
    }
}
