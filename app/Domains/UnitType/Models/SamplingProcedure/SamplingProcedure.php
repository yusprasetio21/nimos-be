<?php

declare(strict_types=1);

namespace App\Domains\UnitType\Models\SamplingProcedure;

use App\Domains\Station\Models\Sampling\Sampling;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\Translatable\HasTranslations;

class SamplingProcedure extends Model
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
     * Get Collection of Sampling
     *
     * @return HasMany
     */
    public function samplings(): HasMany
    {
        return $this->hasMany(Sampling::class);
    }
}
