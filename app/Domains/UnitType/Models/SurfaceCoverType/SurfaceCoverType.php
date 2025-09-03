<?php

declare(strict_types=1);

namespace App\Domains\UnitType\Models\SurfaceCoverType;

use App\Domains\UnitType\Models\SurfaceCoverClassification\SurfaceCoverClassification;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Spatie\Translatable\HasTranslations;

class SurfaceCoverType extends Model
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
        'type',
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

    /**
     * Get SurfaceCoverClassification
     *
     * @return BelongsTo
     */
    public function surfaceCoverClassification(): BelongsTo
    {
        return $this->belongsTo(SurfaceCoverClassification::class, 'type');
    }
}
