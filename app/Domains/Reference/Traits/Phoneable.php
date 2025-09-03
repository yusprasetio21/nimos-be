<?php

declare(strict_types=1);

namespace App\Domains\Reference\Traits;

use App\Domains\Reference\Models\Phone\Phone;
use Illuminate\Database\Eloquent\Relations\MorphOne;

trait Phoneable
{
    /**
     * Get all attached phone to the model.
     *
     * @return \Illuminate\Database\Eloquent\Relations\MorphOne
     */
    public function phone(): MorphOne
    {
        return $this->morphOne(Phone::class, 'phoneable');
    }
}
