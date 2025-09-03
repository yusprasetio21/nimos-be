<?php

declare(strict_types=1);

namespace App\Domains\Auth\Http\Resources;

use App\Domains\Auth\Models\User\User;
use App\Domains\Management\Http\Resources\MenuResource;
use App\Domains\Management\Models\Menu\Menu;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin \App\Domains\Auth\Models\User\User
 */
class ProfileResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     */
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'email' => $this->email,
            'email_organization' => $this->email_organization,
            'organization' => $this->organization,
            'phone' => $this->whenLoaded('phone', function () {
                if ($this->phone !== null) {
                    /** @var \App\Domains\Reference\Models\Phone\Phone $phone */
                    $phone = $this->phone;

                    return $phone->number;
                }
            }),
            'category' => $this->category,
            'is_active' => $this->is_active,
            'roles' => $this->getRoleNames(),
            'permissions' => $this->getPermissionsViaRoles()->pluck('name'),
            'menus' => MenuResource::collection(
                $this->menus->only(
                    Menu::whereNull('parent_id')
                        ->pluck('id')
                        ->toArray()
                )->load([
                    'children' => function ($q) {
                        /** @var User $authUser */
                        $authUser = auth()->user();
                        /** @var Menu $userMenus */
                        $userMenus = $authUser->menus;
                        $menuIds = $userMenus->pluck('id')->toArray();
                        $q->whereIn('id', $menuIds);
                    },
                    'children.children' => function ($q) {
                        /** @var User $authUser */
                        $authUser = auth()->user();
                        /** @var Menu $userMenus */
                        $userMenus = $authUser->menus;
                        $menuIds = $userMenus->pluck('id')->toArray();
                        $q->whereIn('id', $menuIds);
                    },
                ])
            ),
        ];
    }
}
