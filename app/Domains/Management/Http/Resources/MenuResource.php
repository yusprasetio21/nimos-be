<?php

declare(strict_types=1);

namespace App\Domains\Management\Http\Resources;

use App\Domains\Management\Models\Menu\Menu;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin Menu
 */
class MenuResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     */
    public function toArray($request)
    {
        $this->load('permission');

        return [
            'id' => $this->id,
            'label' => $this->label,
            'icon' => $this->icon,
            'url' => $this->url,
            'parent_id' => $this->parent_id,
            'order' => $this->order,
            'is_active' => $this->is_active,
            'type' => $this->type,
            // @phpstan-ignore-next-line
            'permission' => $this->permission->name,
            'children' => MenuResource::collection($this->whenLoaded('children', $this->children, [])),
        ];
    }
}
