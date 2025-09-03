<?php

declare(strict_types=1);

namespace App\Domains\UnitType\Models\OperatingStatus;

use App\Domains\Station\Models\Instrument\Instrument;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Spatie\Translatable\HasTranslations;

class OperatingStatus extends Model
{
    use HasFactory,
        HasTranslations;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<string>
     */
    protected $fillable = [
        'value',
        'description',
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'description' => 'json',
    ];

    /**
     * The attributes that should are defined as translatable.
     *
     * @var array<string>
     */
    protected $translatable = [
        'description',
    ];

    // Relations
    /**
     * Pivot of OperatingStatus
     *
     * @return BelongsToMany
     */
    public function operatingStatuses(): BelongsToMany
    {
        return $this->belongsToMany(
            Instrument::class,
            'instrument_operating_status',
            'operating_status_id',
            'instrument_id',
        )->withPivot([
            'id',
            'from',
            'to',
        ])->withTimestamps();
    }
}
