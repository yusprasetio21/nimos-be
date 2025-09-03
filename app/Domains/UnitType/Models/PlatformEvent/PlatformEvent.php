<?php

declare(strict_types=1);

namespace App\Domains\UnitType\Models\PlatformEvent;

use App\Domains\Station\Models\StationPlatformEventLogbook\StationPlatformEventLogbook;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PlatformEvent extends Model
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
    ];

    // Relations

    /**
     * Get Parent
     *
     * @return BelongsTo
     */
    public function parent(): BelongsTo
    {
        return $this->belongsTo(PlatformEvent::class, 'parent_id')->with('parent');
    }

    /**
     * Get Children
     *
     * @return HasMany
     */
    public function children(): HasMany
    {
        return $this->hasMany(PlatformEvent::class, 'parent_id')->with('children');
    }

    /**
     * Get StationPlatformEventLogbook
     *
     * @return HasMany
     */
    public function stationPlatformEventLogbook(): HasMany
    {
        return $this->hasMany(StationPlatformEventLogbook::class);
    }
}
