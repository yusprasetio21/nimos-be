<?php

declare(strict_types=1);

namespace App\Domains\UnitType\Models\ProgramType;

use App\Domains\Location\Models\Country\Country;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ProgramType extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable
     *
     * @var string[]
     */
    protected $fillable = [
        'id',
        'text',
        'parent_id',
        'country_id',
        'definition',
        'state',
        'notation',
    ];

    /**
     * The attributes that are casts to
     *
     * @var array<string, string>
     */
    protected $casts = [
        'state' => 'json',
    ];

    // Relations
    /**
     * Get ProgramType parent
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function parent(): BelongsTo
    {
        return $this->belongsTo(ProgramType::class, 'parent_id');
    }

    /**
     * Get ProgramType children
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function children(): HasMany
    {
        return $this->hasMany(ProgramType::class, 'parent_id')->with('children');
    }

    /**
     * Get Country
     *
     * @return BelongsTo
     */
    public function country(): BelongsTo
    {
        return $this->belongsTo(Country::class);
    }
}
