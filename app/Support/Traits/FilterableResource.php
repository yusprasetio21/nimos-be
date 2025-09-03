<?php

declare(strict_types=1);

namespace App\Support\Traits;

use Illuminate\Http\Resources\MergeValue;

trait FilterableResource
{
    /**
     * Set the fields to display.
     *
     * @param  array<string, mixed>  $attributes
     * @return array
     */
    protected function fields($attributes)
    {
        return collect($attributes)
            ->reduce(function ($carry, $value, $key) {
                if (is_null($carry)) {
                    return collect([$key => $value]);
                }

                /** @var \Illuminate\Support\Collection $carry */
                if ($value instanceof MergeValue) {
                    return $carry->merge($value->data);
                }

                return $carry->merge([$key => $value]);
            })
            ->only(
                array_keys(
                    array_merge(
                        $this->resource->getAttributes(),
                        $this->resource->getRelations(),
                    )
                )
            )
            ->toArray();
    }
}
