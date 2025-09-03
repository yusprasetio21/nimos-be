<?php

declare(strict_types=1);

namespace App\Domains\Location\Models\Address;

use App\Domains\Location\Events\AddressSaved;
use App\Domains\Location\Events\AddressUpdated;
use App\Domains\Location\Models\City\City;
use App\Domains\Location\Models\District\District;
use App\Domains\Location\Models\PostalCode\PostalCode;
use App\Domains\Location\Models\Province\Province;
use App\Domains\Location\Models\Village\Village;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Staudenmeir\EloquentHasManyDeep\HasOneDeep;
use Staudenmeir\EloquentHasManyDeep\HasRelationships;

class Address extends Model
{
    use HasFactory,
        HasRelationships,
        SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<string>
     */
    protected $fillable = [
        'addressable_id',
        'addressable_type',
        'address',
        'postal_code_id',
        'village_id',
        'district_id',
        'city_id',
    ];

    /**
     * The event map for the model.
     *
     * @var array
     */
    protected $dispatchesEvents = [
        'saved' => AddressSaved::class,
        'updated' => AddressUpdated::class,
    ];

    /*
    |--------------------------------------------------------------------------
    | RELATIONS
    |--------------------------------------------------------------------------
    */
    public function addressable(): MorphTo
    {
        return $this->morphTo();
    }

    public function postalCode(): BelongsTo
    {
        return $this->belongsTo(PostalCode::class);
    }

    public function village(): BelongsTo
    {
        return $this->belongsTo(Village::class);
    }

    public function district(): BelongsTo
    {
        return $this->belongsTo(District::class);
    }

    public function city(): BelongsTo
    {
        return $this->belongsTo(City::class);
    }

    /**
     * Get Province
     *
     * @return HasOneDeep | null
     */
    public function province(): HasOneDeep|null
    {
        if ($this->postalCode !== null) {
            return $this->hasOneDeepFromReverse(
                (new Province())->addresses()
            );
        }

        if ($this->village !== null) {
            return $this->village->province();
        }

        return null;
    }
}
