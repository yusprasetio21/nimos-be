<?php

declare(strict_types=1);

namespace App\Domains\UnitType\Models\SourceOfObservation;

use App\Domains\Station\Models\Deployment\Deployment;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\Translatable\HasTranslations;

class SourceOfObservation extends Model
{
    use HasFactory,
        HasTranslations;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<string>
     */
    protected $fillable = [
        'notation',
        'path',
        'name',
        'description',
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'name' => 'json',
        'description' => 'json',
    ];

    /**
     * The attributes that should are defined as translatable.
     *
     * @var array<string>
     */
    protected $translatable = [
        'name',
        'description',
    ];

    // Relations
    /**
     * Get Deployment
     *
     * @return HasMany
     */
    public function deployment(): HasMany
    {
        return $this->hasMany(Deployment::class);
    }
}
