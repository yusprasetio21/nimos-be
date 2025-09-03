<?php

declare(strict_types=1);

namespace App\Domains\UnitType\Models\Bibliography;

use App\Domains\Station\Models\Station\Station;
use App\Support\Traits\HasModifier;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Bibliography extends Model
{
    use HasFactory,
        HasModifier;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<string>
     */
    protected $fillable = [
        'bibtex',
        'author',
        'year',
        'created_by',
        'updated_by',
    ];

    // Relations
    /**
     * Get Station
     *
     * @return BelongsToMany
     */
    public function stations(): BelongsToMany
    {
        return $this
            ->belongsToMany(
                Station::class,
                'station_bibliography'
            )
            ->withTimestamps();
    }
}
