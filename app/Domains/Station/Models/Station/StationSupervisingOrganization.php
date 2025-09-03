<?php

declare(strict_types=1);

namespace App\Domains\Station\Models\Station;

use App\Domains\Reference\Models\Organization\Organization;
use App\Support\Traits\HasModifier;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StationSupervisingOrganization extends Model
{
    use HasModifier;

    /**
     * The name of the table
     *
     * @var string
     */
    protected $table = 'station_supervising_organization';

    /**
     * The attributes that are mass assignable.
     *
     * @var string[]
     */
    protected $fillable = [
        'from',
        'to',
        'station_id',
        'supervising_organization_id',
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
     * Get organization
     *
     * @return BelongsTo
     */
    public function organization(): BelongsTo
    {
        return $this->belongsTo(Organization::class, 'supervising_organization_id');
    }
}
