<?php

declare(strict_types=1);

namespace App\Domains\Station\Models\MaintenanceLogbook;

use App\Domains\Reference\Models\Organization\Organization;
use App\Domains\Station\Models\Instrument\Instrument;
use App\Support\Traits\HasModifier;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MaintenanceLogbook extends Model
{
    use HasFactory,
        HasModifier;

    /**
     * The attributes that are mass assignable
     *
     * @var string[]
     */
    protected $fillable = [
        'instrument_id',
        'maintenance_date',
        'maintenance_party',
        'individual',
        'description',
        'author',
        'documentation_url',
        'created_by',
        'updated_by',
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'maintenance_date' => 'date:Y-m-d',
    ];

    // Relations
    /**
     * Get Instrument
     *
     * @return BelongsTo
     */
    public function instrument(): BelongsTo
    {
        return $this->belongsTo(Instrument::class);
    }

    /**
     * Get Organization
     *
     * @return BelongsTo
     */
    public function maintenanceParty(): BelongsTo
    {
        return $this->belongsTo(Organization::class, 'maintenance_party');
    }
}
