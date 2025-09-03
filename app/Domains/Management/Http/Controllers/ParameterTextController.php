<?php

declare(strict_types=1);

namespace App\Domains\Management\Http\Controllers;

use App\Domains\Management\Http\Requests\ParameterText\StoreParameterTextRequest;
use App\Domains\Management\Http\Requests\ParameterText\UpdateParameterTextRequest;
use App\Domains\Management\Models\ParameterText\ParameterText;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\QueryBuilder;

/**
 * @group ParameterText Management
 *
 * APIs for managing parameter_states
 */
class ParameterTextController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function index(): JsonResponse
    {
        $parameterTexts = QueryBuilder::for(ParameterText::class)
            ->allowedFields([
                'code',
                'name',
                'tooltip',
                'is_calculated',
                'is_visible',
                'is_basic',
                'is_geophysic',
                'created_by',
                'updated_by',
            ])
            ->allowedFilters([
                'code',
                'name',
                'tooltip',
                AllowedFilter::exact('is_calculated'),
                AllowedFilter::exact('is_visible'),
                AllowedFilter::exact('is_basic'),
                AllowedFilter::exact('is_geophysic'),
            ])
            ->allowedSorts([
                'id',
            ])
            ->jsonPaginate();

        return response()->json($parameterTexts);
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function list(Request $request): JsonResponse
    {
        /** @var array|null $queryFilter */
        $queryFilter = $request->query('filter');
        $lang = (gettype($queryFilter) === 'array' && array_key_exists('lang', $queryFilter)) ? $queryFilter['lang'] : false;

        $parameterTexts = QueryBuilder::for(ParameterText::class)
            ->allowedFields([
                'code',
                'name',
                'tooltip',
                'is_calculated',
                'is_visible',
                'is_basic',
                'is_geophysic',
                'module',
                'created_by',
                'updated_by',
            ])
            ->allowedFilters([
                'code',
                'name',
                'tooltip',
                AllowedFilter::exact('is_calculated'),
                AllowedFilter::exact('is_visible'),
                AllowedFilter::exact('is_basic'),
                AllowedFilter::exact('is_geophysic'),
                AllowedFilter::exact('lang')->ignore('id', 'en'),
            ])
            ->allowedSorts([
                'id',
            ])
            ->get();

        if ($lang !== false && ($lang == 'id' || $lang == 'en')) {
            return response()->json(
                /** @var string $lang */
                $parameterTexts->map(function ($item) use ($lang) {
                    /** @var ParameterText $parameterText */
                    $parameterText = $item;

                    return [
                        'id' => $parameterText->id,
                        'code' => $parameterText->code,
                        'name' => $parameterText->getTranslation('name', $lang),
                        'tooltip' => $parameterText->getTranslation('tooltip', $lang),
                        'created_by' => $parameterText->created_by,
                        'updated_by' => $parameterText->updated_by,
                        'created_at' => $parameterText->created_at,
                        'updated_at' => $parameterText->updated_at,
                        'is_calculated' => $parameterText->is_calculated,
                        'classname' => $parameterText->classname,
                        'column_name' => $parameterText->column_name,
                        'module' => $parameterText->module,
                        'is_mandatory' => $parameterText->is_mandatory,
                        'is_visible' => $parameterText->is_visible,
                        'is_basic' => $parameterText->is_basic,
                        'is_geophysic' => $parameterText->is_geophysic,
                    ];
                })
            );
        }

        return response()->json($parameterTexts);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \App\Domains\Management\Http\Requests\ParameterText\StoreParameterTextRequest  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(StoreParameterTextRequest $request): JsonResponse
    {
        $this->authorize('create', ParameterText::class);

        $validated = $request->validated();
        $parameterText = ParameterText::create($validated);

        return response()->json($parameterText, 201);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Domains\Management\Models\ParameterText\ParameterText  $parameterText
     * @return \Illuminate\Http\JsonResponse
     */
    public function show(ParameterText $parameterText): JsonResponse
    {
        return response()->json($parameterText);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \App\Domains\Management\Http\Requests\ParameterText\UpdateParameterTextRequest  $request
     * @param  \App\Domains\Management\Models\ParameterText\ParameterText  $parameterText
     * @return \Illuminate\Http\JsonResponse
     */
    public function update(UpdateParameterTextRequest $request, ParameterText $parameterText): JsonResponse
    {
        $this->authorize('update', ParameterText::class);

        $validated = $request->validated();
        $parameterText->update($validated);

        return response()->json($parameterText);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Domains\Management\Models\ParameterText\ParameterText  $parameterText
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy(ParameterText $parameterText): JsonResponse
    {
        $this->authorize('delete', ParameterText::class);

        return response()->json($parameterText->delete(), 204);
    }
}
