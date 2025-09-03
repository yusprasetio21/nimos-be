<?php

declare(strict_types=1);

namespace App\Domains\UnitType\Models\ObservingMethod;

use App\Domains\Station\Models\Observation\Observation;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ObservingMethod extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<string>
     */
    protected $fillable = [
        'id',
        'text',
        'parent_id',
        'path',
    ];

    // Relations

    /**
     * Get Parent
     *
     * @return BelongsTo
     */
    public function parent(): BelongsTo
    {
        return $this->belongsTo(ObservingMethod::class, 'parent_id')->with('parent');
    }

    /**
     * Get Children
     *
     * @return HasMany
     */
    public function children(): HasMany
    {
        return $this->hasMany(ObservingMethod::class, 'parent_id')->with('children');
    }

    /**
     * Get Observation
     *
     * @return HasMany
     */
    public function observations(): HasMany
    {
        return $this->hasMany(Observation::class);
    }
}
