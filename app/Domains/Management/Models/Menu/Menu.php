<?php

declare(strict_types=1);

namespace App\Domains\Management\Models\Menu;

use App\Domains\Auth\Models\Permission\Permission;
use App\Domains\Auth\Models\User\User;
use App\Domains\Management\Enums\MenuType;
use App\Domains\Management\Values\Icon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Translatable\HasTranslations;
use Staudenmeir\EloquentHasManyDeep\HasOneDeep;
use Staudenmeir\EloquentHasManyDeep\HasRelationships;

/**
 * App\Domains\Management\Models\Menu\Menu;
 *
 * @property string $label
 * @property Icon $icon
 * @property string $url
 * @property Menu $parent
 * @property int $order
 * @property bool $is_active
 * @property Permission $permission
 * @property MenuType $type
 */
class Menu extends Model
{
    use HasFactory,
        HasRelationships,
        HasTranslations,
        SoftDeletes;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'menus';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<string>
     */
    protected $fillable = [
        'label',
        'icon',
        'url',
        'parent_id',
        'order',
        'is_active',
        'permission_id',
        'type',
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'label' => 'json',
        'icon' => Icon::class,
        'type' => MenuType::class,
    ];

    /**
     * The attributes that should be mutated to dates.
     *
     * @var array
     */
    protected $dates = [
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    /**
     * The attributes that should are defined as translatable.
     *
     * @var array<string>
     */
    protected $translatable = [
        'label',
    ];

    /**
     * Get the parent menu.
     */
    public function parent(): BelongsTo
    {
        return $this->belongsTo(Menu::class, 'parent_id');
    }

    /**
     * Get the child menus.
     */
    public function children(): HasMany
    {
        return $this->hasMany(Menu::class, 'parent_id');
    }

    /**
     * Get the permission.
     */
    public function permission(): BelongsTo
    {
        return $this->belongsTo(Permission::class);
    }

    /**
     * Get the user.
     */
    public function user(): HasOneDeep
    {
        return $this->hasOneDeepFromReverse(
            (new User())->menus()
        );
    }
}
