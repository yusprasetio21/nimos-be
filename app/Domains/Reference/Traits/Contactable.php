<?php

declare(strict_types=1);

namespace App\Domains\Reference\Traits;

use App\Domains\Reference\Models\Contact\Contact;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\Relations\MorphOne;

trait Contactable
{
    /**
     * Get all attached contact to the model.
     *
     * @return \Illuminate\Database\Eloquent\Relations\MorphOne
     */
    public function contact(): MorphOne
    {
        return $this->morphOne(Contact::class, 'contactable');
    }

    /**
     * Get all attached contact to the model.
     *
     * @return \Illuminate\Database\Eloquent\Relations\MorphMany
     */
    public function contacts(): MorphMany
    {
        return $this->morphMany(Contact::class, 'contactable');
    }
}
