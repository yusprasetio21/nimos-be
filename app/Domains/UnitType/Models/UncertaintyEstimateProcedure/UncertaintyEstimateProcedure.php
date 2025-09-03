<?php

declare(strict_types=1);

namespace App\Domains\UnitType\Models\UncertaintyEstimateProcedure;

use App\Domains\UnitType\Data\UncertaintyEstimateProcedureData;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\LaravelData\WithData;
use Spatie\Translatable\HasTranslations;

/**
 * UncertaintyEstimateProcedure Model
 *
 * @property string $notation
 * @property string $name
 * @property string $description
 */
class UncertaintyEstimateProcedure extends Model
{
    use HasFactory,
        HasTranslations,
        WithData;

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

    /** @var mixed */
    protected $dataClass = UncertaintyEstimateProcedureData::class;
}
