<?php

declare(strict_types=1);

namespace App\Domains\Station\Models\ProgramStatus;

use App\Domains\Station\Models\Program\Program;
use App\Domains\Station\Models\ProgramHistory\ProgramHistory;
use App\Domains\UnitType\Models\AffiliationStatus\AffiliationStatus;
use App\Domains\UnitType\Models\DeclaredStatus\DeclaredStatus;
use App\Domains\UnitType\Models\OperatingStatus\OperatingStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ProgramStatus extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable
     *
     * @var string[]
     */
    protected $fillable = [
        'program_id',
        'from',
        'to',
        'affiliation_status_id',
        'declared_status_id',
        'assessed_status_id',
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
     * Get ProgramType
     *
     * @return BelongsTo
     */
    public function program(): BelongsTo
    {
        return $this->belongsTo(Program::class);
    }

    /**
     * Get AffiliationStatus
     *
     * @return BelongsTo
     */
    public function affiliationStatus(): BelongsTo
    {
        return $this->belongsTo(AffiliationStatus::class);
    }

    /**
     * Get DeclaredStatus
     *
     * @return BelongsTo
     */
    public function declaredStatus(): BelongsTo
    {
        return $this->belongsTo(DeclaredStatus::class);
    }

    /**
     * Get OperatingStatus
     *
     * @return BelongsTo
     */
    public function assessedStatus(): BelongsTo
    {
        return $this->belongsTo(OperatingStatus::class, 'assessed_status_id');
    }

    /**
     * Get ProgramHistory
     *
     * @return HasMany
     */
    public function programHistories(): HasMany
    {
        return $this->hasMany(ProgramHistory::class);
    }
}
