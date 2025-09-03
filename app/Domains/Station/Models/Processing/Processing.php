<?php

declare(strict_types=1);

namespace App\Domains\Station\Models\Processing;

use App\Domains\Reference\Models\Organization\Organization;
use App\Domains\Station\Models\DataGeneration\DataGeneration;
use App\Domains\UnitType\Models\IntervalUnit\IntervalUnit;
use App\Support\Traits\HasModifier;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Processing extends Model
{
    use HasFactory,
        HasModifier;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<string>
     */
    protected $fillable = [
        'aggregation_period',
        'interval_unit_id',
        'data_processing_method',
        'software_version',
        'software_repository_url',
        'processing_centre',
        'created_by',
        'updated_by',
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array<string, string>
     */
    protected $casts = [
    ];

    // Relations
    /**
     * Get DataGeneration
     *
     * @return HasOne
     */
    public function dataGeneration(): HasOne
    {
        return $this->hasOne(DataGeneration::class);
    }

    /**
     * Get IntervalUnit
     *
     * @return BelongsTo
     */
    public function intervalUnit(): BelongsTo
    {
        return $this->belongsTo(IntervalUnit::class);
    }

    /**
     * Get Organization for processing_centre
     *
     * @return BelongsTo
     */
    public function processingCentre(): BelongsTo
    {
        return $this->belongsTo(Organization::class, 'processing_centre');
    }
}
