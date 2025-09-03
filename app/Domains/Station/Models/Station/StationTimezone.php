<?php

declare(strict_types=1);

namespace App\Domains\Station\Models\Station;

use App\Domains\Location\Models\Timezone\Timezone;
use App\Support\Traits\HasModifier;
use Illuminate\Database\Eloquent\Concerns\HasTimestamps;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StationTimezone extends Model
{
    use HasTimestamps,
        HasModifier;

    protected $table = 'station_timezone';

    protected $fillable = [
        'from',
        'to',
        'station_id',
        'timezone_id',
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

    /**
     * Get Station
     *
     * @return BelongsTo
     */
    public function station(): BelongsTo
    {
        return $this->belongsTo(Station::class, 'station_id');
    }

    /**
     * Get Timezone
     *
     * @return BelongsTo
     */
    public function timezone(): BelongsTo
    {
        return $this->belongsTo(Timezone::class, 'timezone_id');
    }
}
