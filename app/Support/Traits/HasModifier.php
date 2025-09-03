<?php

declare(strict_types=1);

namespace App\Support\Traits;

use App\Domains\Auth\Models\User\User;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

trait HasModifier
{
    /**
     * Automatically insert user id to Model
     *
     * @return void
     */
    public static function bootHasModifier(): void
    {
        /** insert user id to created_by and updated_by on event creating */
        static::creating(function ($model) {
            $hasCreatedBy = in_array('created_by', $model->fillable);
            $hasUpdatedBy = in_array('updated_by', $model->fillable);

            if ($hasCreatedBy && ! $model->isDirty('created_by')) {
                $model->created_by = auth()->id();
            }

            if ($hasUpdatedBy && ! $model->isDirty('updated_by')) {
                $model->updated_by = auth()->id();
            }
        });

        /** insert user id to updated_by on event updating */
        static::updating(function ($model) {
            $hasUpdatedBy = in_array('updated_by', $model->fillable);

            if ($hasUpdatedBy && ! $model->isDirty('updated_by')) {
                $model->updated_by = auth()->id();
            }
        });
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updatedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
}
