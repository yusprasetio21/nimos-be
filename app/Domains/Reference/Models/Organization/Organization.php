<?php

declare(strict_types=1);

namespace App\Domains\Reference\Models\Organization;

use App\Domains\Auth\Models\User\User;
use App\Domains\Location\Models\Country\Country;
use App\Domains\Location\Traits\Addressable;
use App\Domains\Reference\Enums\OrganizationCategory;
use App\Domains\Reference\Traits\Contactable;
use App\Domains\Reference\Traits\Phoneable;
use App\Domains\Station\Models\Deployment\Deployment;
use App\Domains\Station\Models\Processing\Processing;
use App\Domains\Station\Models\Station\Station;
use App\Domains\Station\Models\Station\StationSupervisingOrganization;
use App\Support\Traits\HasIsActive;
use App\Support\Traits\HasModifier;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Staudenmeir\EloquentHasManyDeep\HasManyDeep;
use Staudenmeir\EloquentHasManyDeep\HasRelationships;

/**
 * @property int $station_instruments_count
 * @property bool $has_pic_user
 * @property bool $has_station
 */
class Organization extends Model implements HasMedia
{
    use Addressable,
        Contactable,
        HasFactory,
        HasIsActive,
        HasModifier,
        HasRelationships,
        InteractsWithMedia,
        Phoneable,
        SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<string>
     */
    protected $fillable = [
        'long_name',
        'short_name',
        'url',
        'country_id',
        'category',
        'is_active',
        'is_oscar',
        'created_by',
        'updated_by',
    ];

    /** The attributes that are cast to
     *
     * @var array<string, string>
     */
    protected $casts = [
        'category' => OrganizationCategory::class,
    ];

    /**
     * The accessors to append to the model's array form.
     *
     * @var array
     */
    protected $appends = [
        'has_pic_user',
        'has_station',
    ];

    /*
    |--------------------------------------------------------------------------
    | ACCESSORS
    |--------------------------------------------------------------------------
    */
    /**
     * Get the existence of pic user in organization.
     *
     * @return \Illuminate\Database\Eloquent\Casts\Attribute
     */
    protected function hasPicUser(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->users->filter(fn ($user) => $user->hasRole('pic'))->count() > 0,
        );
    }

    /**
     * Get the existence of station in organization.
     *
     * @return \Illuminate\Database\Eloquent\Casts\Attribute
     */
    protected function hasStation(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->stationSupervisingOrganizations->count() > 0,
        );
    }

    /*
    |--------------------------------------------------------------------------
    | RELATIONS
    |--------------------------------------------------------------------------
    */
    /**
     * Set PhotoGallery Media Collection
     *
     * @return void
     */
    public function registerMediaCollection(): void
    {
        $this->addMediaCollection('ingest_metadata');
    }

    /**
     * Get User[]
     *
     * @return HasMany
     */
    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    /**
     * Get Country
     *
     * @return BelongsTo
     */
    public function country(): BelongsTo
    {
        return $this->belongsTo(Country::class);
    }

    /**
     * Get StationSupervisingOrganization[]
     *
     * @return HasMany
     */
    public function stationSupervisingOrganizations(): HasMany
    {
        return $this->hasMany(StationSupervisingOrganization::class, 'supervising_organization_id');
    }

    /**
     * Get Station[]
     *
     * @return HasManyDeep
     */
    public function stations(): HasManyDeep
    {
        return $this->hasManyDeepFromRelations(
            $this->stationSupervisingOrganizations(),
            (new StationSupervisingOrganization())->station()
        );
    }

    /**
     * Get Collection of User
     *
     * @return HasManyDeep
     */
    public function stationUsers(): HasManyDeep
    {
        return $this->hasManyDeepFromRelations(
            $this->stations(),
            (new Station())->users(),
        );
    }

    /**
     * Get Collection of Coordinate
     *
     * @return HasManyDeep
     */
    public function stationCoordinates(): HasManyDeep
    {
        return $this->hasManyDeepFromRelations(
            $this->stations(),
            (new Station())->coordinates(),
        );
    }

    /**
     * Get Collection of Instrument
     *
     * @return HasManyDeep
     */
    public function stationInstruments(): HasManyDeep
    {
        return $this->hasManyDeepFromRelations(
            $this->stations(),
            (new Station())->instruments(),
        );
    }

    /**
     * Get Deployment
     *
     * @return HasMany
     */
    public function deployment(): HasMany
    {
        return $this->hasMany(Deployment::class);
    }

    /**
     * Get Processing
     *
     * @return HasMany
     */
    public function processings(): HasMany
    {
        return $this->hasMany(Processing::class, 'processing_centre');
    }
}
