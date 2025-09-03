<?php

declare(strict_types=1);

namespace App\Domains\Station\Models\Wigos;

use App\Domains\Station\Data\WigosData;
use App\Domains\UnitType\Models\UsageType\UsageType;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Spatie\LaravelData\WithData;

class Wigos extends Model
{
    use HasFactory, WithData;

    /**
     * The attributes that are mass assignable.
     *
     * @var string[]
     */
    protected $fillable = [
        'wigos_identifier',
        'issuer_identifier',
        'usage_type_id',
        'sequence',
    ];

    /** @var mixed */
    protected $dataClass = WigosData::class;

    public function usageType(): BelongsTo
    {
        return $this->belongsTo(UsageType::class);
    }
}
