<?php

declare(strict_types=1);

namespace App\Domains\Auth\Models\User;

use App\Domains\Auth\Enums\UserCategory;
use App\Domains\Auth\Enums\UserStatus;
use App\Domains\Auth\Events\UserSaved;
use App\Domains\Auth\Events\UserUpdated;
use App\Domains\Auth\Models\Permission\Permission;
use App\Domains\Auth\Models\Role\Role;
use App\Domains\Location\Models\Address\Address;
use App\Domains\Location\Traits\Addressable;
use App\Domains\Reference\Models\Organization\Organization;
use App\Domains\Reference\Traits\Contactable;
use App\Domains\Reference\Traits\Phoneable;
use App\Domains\Station\Models\Deployment\Deployment;
use App\Domains\Station\Models\Station\Station;
use App\Support\Traits\HasIsActive;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Passport\HasApiTokens;
use OwenIt\Auditing\Auditable;
use OwenIt\Auditing\Contracts\Auditable as ContractsAuditable;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\Permission\Traits\HasRoles;
use Staudenmeir\EloquentHasManyDeep\HasManyDeep;
use Staudenmeir\EloquentHasManyDeep\HasRelationships;

/**
 * App\Domains\Auth\Models\User\User
 *
 * @property string $name
 * @property string $email
 * @property string $email_organization
 * @property string $password
 * @property UserCategory $category
 * @property Organization $organization
 * @property UserStatus $is_active
 */
class User extends Authenticatable implements MustVerifyEmail, ContractsAuditable, HasMedia
{
    use Addressable,
        Auditable,
        Contactable,
        HasApiTokens,
        HasFactory,
        HasIsActive,
        HasRelationships,
        HasRoles,
        InteractsWithMedia,
        Notifiable,
        Phoneable,
        SoftDeletes,
        UserScope;

    /**
     * The attributes that are mass assignable.
     *
     * @var string[]
     */
    protected $fillable = [
        'name',
        'email',
        'email_organization',
        'password',
        'category',
        'organization_id',
        'is_active',
    ];

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'category' => UserCategory::class,
        'is_active' => UserStatus::class,
    ];

    /**
     * The event map for the model.
     *
     * @var array
     */
    protected $dispatchesEvents = [
        'saved' => UserSaved::class,
        'updated' => UserUpdated::class,
    ];

    /*
    |--------------------------------------------------------------------------
    | ACCESSORS
    |--------------------------------------------------------------------------
    */
    protected function village(): Attribute
    {
        $this->loadMissing('address');

        /** @var ?Address $address */
        $address = empty($this->address) ? null : $this->address->loadMissing('village');

        return Attribute::make(
            get: fn ($value) => $address?->village,
        )->shouldCache();
    }

    protected function district(): Attribute
    {
        $this->loadMissing('address');

        /** @var ?Address $address */
        $address = empty($this->address) ? null : $this->address->loadMissing('district');

        return Attribute::make(
            get: fn ($value) => $address?->district,
        )->shouldCache();
    }

    protected function city(): Attribute
    {
        $this->loadMissing('address');

        /** @var ?Address $address */
        $address = empty($this->address) ? null : $this->address->loadMissing('city');

        return Attribute::make(
            get: fn ($value) => $address?->city,
        )->shouldCache();
    }

    protected function province(): Attribute
    {
        $this->loadMissing('address');

        /** @var ?Address $address */
        $address = empty($this->address) ? null : $this->address->loadMissing('province');

        return Attribute::make(
            get: fn ($value) => $address?->province(),
        )->shouldCache();
    }

    /*
    |--------------------------------------------------------------------------
    | RELATIONSHIOP
    |--------------------------------------------------------------------------
    */

    /**
     * Get RolePermissions.
     *
     * @return \Staudenmeir\EloquentHasManyDeep\HasManyDeep
     */
    public function rolePermissions(): HasManyDeep
    {
        return $this->hasManyDeepFromRelations(
            $this->roles(),
            (new Role())->permissions(),
        );
    }

    /**
     * Get Menus.
     *
     * @return \Staudenmeir\EloquentHasManyDeep\HasManyDeep
     */
    public function menus(): HasManyDeep
    {
        return $this->hasManyDeepFromRelations(
            $this->rolePermissions(),
            (new Permission())->menus(),
        );
    }

    /**
     * Get User parent
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function parent(): BelongsTo
    {
        return $this->belongsTo(User::class, 'parent_id');
    }

    /**
     * Get User children
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function children(): HasMany
    {
        return $this->hasMany(User::class, 'parent_id')->with('children');
    }

    /**
     * Get User Stations
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany
     */
    public function stations(): BelongsToMany
    {
        return $this->belongsToMany(Station::class, 'station_user')->withTimestamps();
    }

    /**
     * Get User Organization
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function organization(): BelongsTo
    {
        return $this->belongsTo(Organization::class);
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
     * Register Media Collection for user_document
     *
     * @return void
     */
    public function registerMediaCollections(): void
    {
        $this
            ->addMediaCollection('user_document')
            ->singleFile();
    }
}
