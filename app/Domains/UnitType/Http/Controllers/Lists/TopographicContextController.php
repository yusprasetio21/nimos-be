<?php

declare(strict_types=1);

namespace App\Domains\UnitType\Http\Controllers\Lists;

use App\Domains\UnitType\Http\Resources\TopographicContextResource;
use App\Domains\UnitType\Models\TopographicContext\TopographicContext;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * @group TopographicContext List
 *
 * APIs for viewing topographic_contexts list
 *
 * @unauthenticated
 */
class TopographicContextController extends Controller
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

        $query = TopographicContext::all();

        if ($lang !== false && ($lang == 'id' || $lang == 'en')) {
            return response()->json(
                /** @var string $lang */
                $query->map(function ($item) use ($lang) {
                    /** @var TopographicContext $TopographicContext */
                    $topographicContext = $item;

                    return [
                        'id' => $topographicContext->id,
                        'notation' => $topographicContext->notation,
                        'name' => $topographicContext->getTranslation('name', $lang) != null ? $topographicContext->getTranslation('name', $lang) : $topographicContext->name,
                        'description' => $topographicContext->getTranslation('description', $lang) != null ? $topographicContext->getTranslation('description', $lang) : $topographicContext->description,
                        'created_at' => $topographicContext->created_at,
                        'updated_at' => $topographicContext->updated_at,
                    ];
                })
            );
        }

        $result = TopographicContextResource::collection($query);

        return response()->json($result);
    }
}
