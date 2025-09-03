<?php

declare(strict_types=1);

namespace App\Domains\Station\Services;

use App\Domains\Station\Models\Deployment\Deployment;
use App\Domains\Station\Models\Station\Station;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class StationMediaService
{
    public function createNewPhoto(array $photo, Station|Deployment $model, string $collectionName): void
    {
        $model
            ->addMedia($photo['photo'])
            ->withCustomProperties([
                'caption' => $photo['caption'] ?? null, // string
                'date_taken' => $photo['date_taken'] ?? null, // datetime
                'direction_of_view_id' => $photo['direction_of_view_id'] ?? null, // int ref:direction_of_views
                'angle_of_view_id' => $photo['angle_of_view_id'] ?? null, // int ref:angle_of_views
                'owner' => $photo['owner'] ?? null, // string
                'is_entitled' => $photo['is_entitled'] ?? false, // boolean
                'is_agreed' => $photo['is_agreed'] ?? false, // boolean
                'created_by' => auth()->id(), // int ref:users
                'updated_by' => auth()->id(), // int ref:users
            ])
            ->sanitizingFileName(function ($fileName) {
                return strtolower(str_replace(['#', '/', '\\', ' '], '-', $fileName));
            })
            ->toMediaCollection($collectionName);
    }

    public function syncPhoto(array $data, Station|Deployment $model, string $collectionName): void
    {
        if (empty($data)) {
            $model->clearMediaCollection($collectionName);
        } else {
            foreach ($data as $datum) {
                if (
                    array_key_exists('id', $datum) &&
                    ! empty($datum['id'])
                ) {
                    /** @var Media $media */
                    $media = Media::find($datum['id']);

                    foreach ($datum as $key => $value) {
                        $media->setCustomProperty($key, $value);
                    }

                    $media->save();
                } else {
                    $this->createNewPhoto($datum, $model, $collectionName);
                }
            }
        }
    }

    public function createNewDocument(array $document, Station $station): void
    {
        $station
            ->addMedia($document['document'])
            ->withCustomProperties([
                'title' => $document['title'] ?? null,
                'author' => $document['author'] ?? null,
                'description' => $document['description'] ?? null,
                'date' => $document['date'] ?? null,
            ])
            ->sanitizingFileName(function ($fileName) {
                return strtolower(str_replace(['#', '/', '\\', ' '], '-', $fileName));
            })
            ->toMediaCollection('station_document');
    }

    public function syncDocument(array $media, Station $station): void
    {
        if (empty($media['document'])) {
            $station->clearMediaCollection('station_document');
        } else {
            foreach ($media as $medium) {
                if (
                    array_key_exists('id', $medium) &&
                    ! empty($medium['id'])
                ) {
                    /** @var Media $media */
                    $media = Media::find($medium['id']);

                    foreach ($medium as $key => $value) {
                        $media->setCustomProperty($key, $value);
                    }

                    $media->save();
                } else {
                    $this->createNewDocument($medium, $station);
                }
            }
        }
    }
}
