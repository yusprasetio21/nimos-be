<?php

declare(strict_types=1);

namespace App\Support\Traits;

trait HasIsActive
{
    /**
     * Automatically change is_active status on model
     *
     * @return void
     */
    public static function bootHasIsActive(): void
    {
        static::deleting(function ($model) {
            $hasIsActive = in_array('is_active', $model->fillable);

            if ($hasIsActive && ! $model->isDirty('is_active')) {
                $model->is_active = 2;
            }
        });

        static::restoring(function ($model) {
            $hasIsActive = in_array('is_active', $model->fillable);

            if ($hasIsActive && ! $model->isDirty('is_active')) {
                $model->is_active = 0;
            }
        });
    }
}
