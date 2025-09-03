<?php

declare(strict_types=1);

namespace App\Domains\Station\Http\Resources;

use App\Domains\Auth\Http\Resources\UserShowResource;
use App\Domains\Auth\Models\User\User;
use App\Domains\UnitType\Http\Resources\AngleOfViewResource;
use App\Domains\UnitType\Http\Resources\DirectionOfViewResource;
use App\Domains\UnitType\Models\AngleOfView\AngleOfView;
use App\Domains\UnitType\Models\DirectionOfView\DirectionOfView;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin \Spatie\MediaLibrary\MediaCollections\Models\Media
 */
class StationPhotoGalleryResource extends JsonResource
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
            'model_type' => $this->model_type,
            'model_id' => $this->model_id,
            'uuid' => $this->uuid,
            'collection_name' => $this->collection_name,
            'name' => $this->name,
            'file_name' => $this->file_name,
            'mime_type' => $this->mime_type,
            'disk' => $this->disk,
            'conversions_disk' => $this->conversions_disk,
            'size' => $this->size,
            'manipulations' => $this->manipulations,
            'custom_properties' => [
                'caption' => $this->custom_properties['caption'],
                'date_taken' => $this->custom_properties['date_taken'],
                'direction_of_view' => ! empty($this->custom_properties['direction_of_view_id']) ?
                    new  DirectionOfViewResource(DirectionOfView::find($this->custom_properties['direction_of_view_id'])) :
                    null,
                'angle_of_view' => ! empty($this->custom_properties['angle_of_view_id']) ?
                    new AngleOfViewResource(AngleOfView::find($this->custom_properties['angle_of_view_id'])) :
                    null,
                'owner' => $this->custom_properties['owner'],
                'is_entitled' => $this->custom_properties['is_entitled'],
                'is_agreed' => $this->custom_properties['is_agreed'],
                'created_by' => ! empty($this->custom_properties['created_by']) ?
                    new UserShowResource(User::find($this->custom_properties['created_by'])) :
                    null,
                'updated_by' => ! empty($this->custom_properties['updated_by']) ?
                    new UserShowResource(User::find($this->custom_properties['updated_by'])) :
                    null,
            ],
            'generated_conversions' => $this->generated_conversions,
            'responsive_images' => $this->responsive_images,
            'order_column' => $this->order_column,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            // @phpstan-ignore-next-line
            'original_url' => $this->original_url,
            // @phpstan-ignore-next-line
            'preview_url' => $this->preview_url,
        ];
    }
}
