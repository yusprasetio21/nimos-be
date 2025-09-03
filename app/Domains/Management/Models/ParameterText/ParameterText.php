<?php

declare(strict_types=1);

namespace App\Domains\Management\Models\ParameterText;

use App\Support\Traits\HasModifier;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

class ParameterText extends Model
{
    use HasFactory,
        HasModifier,
        HasTranslations;

    /**
     * The attributes that are mass assignable
     *
     * @var array<string>
     */
    protected $fillable = [
        'id',
        'code',
        'name',
        'tooltip',
        'is_calculated',
        'created_by',
        'updated_by',
        'classname',
        'column_name',
        'is_mandatory',
        'is_visible',
        'is_basic',
        'is_geophysic',
        'module',
    ];

    /**
     * The attributes that are cast into native types
     *
     * @var array<string, string>
     */
    protected $casts = [
        'name' => 'json',
        'tooltip' => 'json',
    ];

    /**
     * The attributes that should are defined as translatable.
     *
     * @var array<string>
     */
    protected $translatable = [
        'name',
        'tooltip',
    ];

    // Relations
    /**
     * Scope a query to only include calculated parameter text.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return void
     */
    public function scopeIsCalculated($query)
    {
        $query->where('is_calculated', true);
    }
}
