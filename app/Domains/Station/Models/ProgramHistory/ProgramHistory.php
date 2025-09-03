<?php

declare(strict_types=1);

namespace App\Domains\Station\Models\ProgramHistory;

use App\Domains\Station\Models\Program\Program;
use App\Domains\Station\Models\Station\Station;
use App\Domains\UnitType\Models\DeclaredStatus\DeclaredStatus;
use App\Domains\UnitType\Models\OperatingStatus\OperatingStatus;
use App\Support\Traits\HasModifier;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProgramHistory extends Model
{
    use HasFactory,
        HasModifier;

    /**
     * The attributes that are mass assignable
     *
     * @var string[]
     */
    protected $fillable = [
        'station_id',
        'from',
        'to',
        'program_id',
        'declared_status_id',
        'assessed_status_id',
        'created_by',
        'updated_by',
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
     * Get Program
     *
     * @return BelongsTo
     */
    public function stationNetworkAffiliation(): BelongsTo
    {
        return $this->belongsTo(Program::class);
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
}
