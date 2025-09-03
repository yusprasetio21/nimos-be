<?php

declare(strict_types=1);

namespace App\Domains\Location\Traits;

use App\Domains\Location\Models\Coordinate\Coordinate;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\Relations\MorphOne;

trait Coordinatable
{
    /**
     * Register a deleted model event with the dispatcher.
     *
     * @param  \Closure|string  $callback
     * @return void
     */
    abstract public static function deleted($callback);

    /**
     * Boot the coordinatable trait for the model.
     *
     * @return void
     */
    public static function bootCoordinatable()
    {
        static::deleted(function (self $model) {
            $model->coordinate()->delete();
        });
    }

    /**
     * Get all attached coordinates to the model.
     *
     * @return \Illuminate\Database\Eloquent\Relations\MorphMany
     */
    public function coordinates(): MorphMany
    {
        return $this->morphMany(Coordinate::class, 'coordinatable');
    }

    /**
     * Get all attached coordinates to the model.
     *
     * @return \Illuminate\Database\Eloquent\Relations\MorphOne
     */
    public function coordinate(): MorphOne
    {
        return $this->morphOne(Coordinate::class, 'coordinatable');
    }
}
