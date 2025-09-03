<?php

declare(strict_types=1);

namespace App\Domains\Station\Models\Station;

use App\Domains\Location\Models\Address\Address;
use App\Domains\Location\Traits\Addressable;
use App\Domains\Location\Traits\Coordinatable;
use App\Domains\Station\Events\StationSaved;
use App\Domains\Station\Events\StationUpdated;
use App\Support\Traits\HasModifier;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;
use OwenIt\Auditing\Auditable;
use OwenIt\Auditing\Contracts\Auditable as ContractsAuditable;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Staudenmeir\EloquentHasManyDeep\HasRelationships;

/**
 * @property ?int $wigos_id
 * @property bool $users_exists
 */
class Station extends Model implements ContractsAuditable, HasMedia
{
    use Addressable,
        Auditable,
        Coordinatable,
        HasFactory,
        HasModifier,
        HasRelationships,
        InteractsWithMedia,
        Notifiable,
        StationRelations;

    /**
     * The attributes that are mass assignable.
     *
     * @var string[]
     */
    protected $fillable = [
        'name',
        'identifier',
        'date_established',
        'date_closed',
        'wigos_id',
        'wmo_region_type_id',
        'station_local_type_id',
        'usage_type_id',
        'station_type_id',
        'station_url',
        'other_url',
        'created_by',
        'updated_by',
        'province_id',
        'progress',
        'max_level_of_exposure',
        'total_instrument',
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'date_established' => 'date:Y-m-d',
        'date_closed' => 'date:Y-m-d',
    ];

    /**
     * The accessors to append to the model's array form.
     *
     * @var array
     */
    protected $appends = [
        'village',
        'district',
        'city',
        'photo_gallery',
        'station_document',
    ];

    /**
     * The event map for the model.
     *
     * @var array
     */
    protected $dispatchesEvents = [
        'saved' => StationSaved::class,
        'updated' => StationUpdated::class,
    ];

    /*
    |--------------------------------------------------------------------------
    | ACCESSORS
    |--------------------------------------------------------------------------
    */
    protected function village(): Attribute
    {
        if (empty($this->loadMissing('address')->address)) {
            return Attribute::make(get: fn ($value) => null);
        }

        return Attribute::make(
            get: function ($value) {
                /** @var Address $address */
                $address = $this->loadMissing('address')->address;

                return $address->load('village')->village;
            }
        )->shouldCache();
    }

    protected function district(): Attribute
    {
        if (empty($this->loadMissing('address')->address)) {
            return Attribute::make(get: fn ($value) => null);
        }

        return Attribute::make(
            get: function ($value) {
                /** @var Address $address */
                $address = $this->loadMissing('address')->address;

                return $address->load('district')->district;
            }
        )->shouldCache();
    }

    protected function city(): Attribute
    {
        if (empty($this->loadMissing('address')->address)) {
            return Attribute::make(get: fn ($value) => null);
        }

        return Attribute::make(
            get: function ($value) {
                /** @var Address $address */
                $address = $this->loadMissing('address')->address;

                return $address->load('city')->city;
            }
        )->shouldCache();
    }

    public function photoGallery(): Attribute
    {
        return Attribute::make(
            get: fn ($value) => $this->getMedia('photo_gallery')->all(),
        );
    }

    public function stationDocument(): Attribute
    {
        return Attribute::make(
            get: fn ($value) => $this->getMedia('station_document')->all(),
        );
    }

    /*
    |--------------------------------------------------------------------------
    | SCOPES
    |--------------------------------------------------------------------------
    */
    /**
     * Scope a query to only include operational stations.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return void
     */
    public function scopeOperational(Builder $query): void
    {
        $query->whereNull('date_closed');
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
        $this->addMediaCollection('photo_gallery');
        /**
         * Main property:
         * - photo
         * Custom properties:
         * - caption string
         * - date_taken datetime
         * - direction_of_view_id int ref:direction_of_views
         * - angle_of_view_id int ref:angle_of_views
         * - owner string
         * - is_entitled boolean
         * - is_agreed boolean
         * - created_by int ref:users
         * - updated_by int ref:users
         */
        $this->addMediaCollection('station_document');
        /**
         * Main property:
         * - document
         * Custom properties:
         * - title string
         * - author string
         * - description string
         * - date date
         */
    }
}
