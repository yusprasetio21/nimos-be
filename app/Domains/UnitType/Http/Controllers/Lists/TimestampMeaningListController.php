<?php

declare(strict_types=1);

namespace App\Domains\UnitType\Http\Controllers\Lists;

use App\Domains\UnitType\Http\Resources\TimestampMeaningResource;
use App\Domains\UnitType\Models\TimestampMeaning\TimestampMeaning;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * @group TimestampMeaning List
 *
 * APIs for viewing timestamp_meanings list
 *
 * @unauthenticated
 */
class TimestampMeaningListController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function __invoke(Request $request): JsonResponse
    {
        /** @var array|null $queryFilter */
        $queryFilter = $request->query('filter');
        $lang = (gettype($queryFilter) === 'array' && array_key_exists('lang', $queryFilter)) ? $queryFilter['lang'] : false;

        $query = TimestampMeaning::all();
        if ($lang !== false && ($lang == 'id' || $lang == 'en')) {
            return response()->json(
                /** @var string $lang */
                $query->map(function ($item) use ($lang) {
                    /** @var TimestampMeaning $timestamp */
                    $timestamp = $item;

                    return [
                        'id' => $timestamp->id,
                        'notation' => $timestamp->notation,
                        'name' => $timestamp->getTranslation('name', $lang) != null ? $timestamp->getTranslation('name', $lang) : $timestamp->name,
                        'description' => $timestamp->getTranslation('description', $lang) != null ? $timestamp->getTranslation('description', $lang) : $timestamp->description,
                        'created_at' => $timestamp->created_at,
                        'updated_at' => $timestamp->updated_at,
                    ];
                })
            );
        }
        $result = TimestampMeaningResource::collection($query);

        return response()->json($result);
    }
}
