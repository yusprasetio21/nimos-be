<?php

declare(strict_types=1);

namespace App\Domains\Management\Models\News;

use App\Support\Traits\HasIsActive;
use App\Support\Traits\HasModifier;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class News extends Model
{
    use HasIsActive,
        HasModifier,
        HasFactory,
        SoftDeletes;

    /**
     * The attributes that are mass assignable
     *
     * @var array<string>
     */
    protected $fillable = [
        'title',
        'news',
        'is_active',
        'created_by',
        'updated_by',
    ];
}
