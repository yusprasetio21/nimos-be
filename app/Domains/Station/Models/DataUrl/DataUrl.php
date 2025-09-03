<?php

declare(strict_types=1);

namespace App\Domains\Station\Models\DataUrl;

use App\Domains\Station\Models\Deployment\Deployment;
use App\Support\Traits\HasModifier;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DataUrl extends Model
{
    use HasFactory,
        HasModifier;

    /**
     * The attributes that are mass assignable
     *
     * @var string[]
     */
    protected $fillable = [
        'deployment_id',
        'url',
        'created_by',
        'updated_by',
    ];

    // Relations
    /**
     * Get Deployment
     *
     * @return BelongsTo
     */
    public function deployment(): BelongsTo
    {
        return $this->belongsTo(Deployment::class);
    }
}
