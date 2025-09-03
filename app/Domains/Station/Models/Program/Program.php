<?php

declare(strict_types=1);

namespace App\Domains\Station\Models\Program;

use App\Domains\Station\Models\Observation\Observation;
use App\Domains\Station\Models\ProgramHistory\ProgramHistory;
use App\Domains\Station\Models\ProgramStatus\ProgramStatus;
use App\Domains\Station\Models\Station\Station;
use App\Domains\UnitType\Models\ProgramType\ProgramType;
use App\Support\Traits\HasModifier;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Staudenmeir\EloquentHasManyDeep\HasRelationships;

class Program extends Model
{
    use HasFactory,
        HasRelationships,
        HasModifier;

    /**
     * The attributes that are mass assignable
     *
     * @var string[]
     */
    protected $fillable = [
        'program_specific_identifier',
        'program_type_id',
        'created_by',
        'updated_by',
    ];

    // Relations
    /**
     * Get ProgramType
     *
     * @return BelongsTo
     */
    public function programType(): BelongsTo
    {
        return $this->belongsTo(ProgramType::class);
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

    /**
     * Get Collection of ProgramStatus
     *
     * @return HasMany
     */
    public function programStatuses(): HasMany
    {
        return $this->hasMany(ProgramStatus::class);
    }

    /**
     * Get Collection of Observation
     *
     * @return BelongsToMany
     */
    public function observations(): BelongsToMany
    {
        return $this->belongsToMany(Observation::class);
    }

    /**
     * Get Collection of Station
     *
     * @return BelongsToMany
     */
    public function stations(): BelongsToMany
    {
        return $this->belongsToMany(Station::class);
    }
}
