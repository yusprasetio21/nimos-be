<?php

declare(strict_types=1);

namespace App\Domains\UnitType\Models\ApplicationArea;

use App\Domains\Station\Models\Deployment\Deployment;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Spatie\Translatable\HasTranslations;

class ApplicationArea extends Model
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
     * @return BelongsToMany
     */
    public function deployments(): BelongsToMany
    {
        return $this->belongsToMany(
            Deployment::class,
            'deployment_application_area',
            'application_area_id',
            'deployment_id'
        )->withTimestamps();
    }
}
