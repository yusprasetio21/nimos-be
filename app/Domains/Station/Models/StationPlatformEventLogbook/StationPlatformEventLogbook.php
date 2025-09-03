<?php

declare(strict_types=1);

namespace App\Domains\Station\Models\StationPlatformEventLogbook;

use App\Domains\Station\Models\Station\Station;
use App\Domains\UnitType\Models\PlatformEvent\PlatformEvent;
use App\Support\Traits\HasModifier;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StationPlatformEventLogbook extends Model
{
    use HasFactory,
        HasModifier;

    /**
     * The attributes that are mass assignable
     *
     * @var string[]
     */
    protected $fillable = [
        'from',
        'to',
        'description',
        'author',
        'online_reference',
        'station_id',
        'platform_event_id',
        'created_by',
        'updated_by',
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'from' => 'date:Y-m-d',
        'to' => 'date:Y-m-d',
    ];

    // Relations
    /**
     * Get Station
     *
     * @return BelongsTo
     */
    public function station(): BelongsTo
    {
        return $this->belongsTo(Station::class);
    }

    /**
     * Get PlatformEvent
     *
     * @return BelongsTo
     */
    public function platformEvent(): BelongsTo
    {
        return $this->belongsTo(PlatformEvent::class);
    }
}
