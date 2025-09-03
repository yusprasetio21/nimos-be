<?php

declare(strict_types=1);

namespace App\Domains\Auth\Models\User;

use App\Support\Traits\HasParentModel;

final class PersonInCharge extends User
{
    use HasParentModel;
}
