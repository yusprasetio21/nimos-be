<?php

declare(strict_types=1);

namespace App\Domains\Station\Models\DataGeneration;

use App\Domains\Station\Models\Deployment\Deployment;
use App\Domains\Station\Models\Processing\Processing;
use App\Domains\Station\Models\Reporting\Reporting;
use App\Domains\Station\Models\Sampling\Sampling;
use App\Support\Traits\HasModifier;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DataGeneration extends Model
{
    use HasFactory,
        HasModifier;

    /**
     * The attributes that are mass assignable
     *
     * @var string[]
     */
    protected $fillable = [
        'deployment_id',
        'from',
        'to',
        'sampling_id',
        'processing_id',
        'reporting_id',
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
     * Get Deployment
     *
     * @return BelongsTo
     */
    public function deployment(): BelongsTo
    {
        return $this->belongsTo(Deployment::class);
    }

    public function sampling(): BelongsTo
    {
        return $this->belongsTo(Sampling::class);
    }

    public function processing(): BelongsTo
    {
        return $this->belongsTo(Processing::class);
    }

    public function reporting(): BelongsTo
    {
        return $this->belongsTo(Reporting::class);
    }
}
