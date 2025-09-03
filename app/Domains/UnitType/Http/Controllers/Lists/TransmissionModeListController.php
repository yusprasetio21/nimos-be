<?php

declare(strict_types=1);

namespace App\Domains\UnitType\Http\Controllers\Lists;

use App\Domains\UnitType\Http\Resources\TransmissionModeResource;
use App\Domains\UnitType\Models\TransmissionMode\TransmissionMode;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * @group TransmissionMode List
 *
 * APIs for viewing transmission_modes list
 *
 * @unauthenticated
 */
class TransmissionModeListController extends Controller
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

        $query = TransmissionMode::all();
        if ($lang !== false && ($lang == 'id' || $lang == 'en')) {
            return response()->json(
                /** @var string $lang */
                $query->map(function ($item) use ($lang) {
                    /** @var TransmissionMode $transmissionMode */
                    $transmissionMode = $item;

                    return [
                        'id' => $transmissionMode->id,
                        'notation' => $transmissionMode->notation,
                        'name' => $transmissionMode->getTranslation('name', $lang) != null ? $transmissionMode->getTranslation('name', $lang) : $transmissionMode->name,
                        'description' => $transmissionMode->getTranslation('description', $lang) != null ? $transmissionMode->getTranslation('description', $lang) : $transmissionMode->description,
                        'created_at' => $transmissionMode->created_at,
                        'updated_at' => $transmissionMode->updated_at,
                    ];
                })
            );
        }
        $result = TransmissionModeResource::collection($query);

        return response()->json($result);
    }
}
