<?php

declare(strict_types=1);

namespace App\Domains\Management\Http\Controllers;

use App\Domains\Management\Http\Requests\News\StoreNewsRequest;
use App\Domains\Management\Http\Requests\News\UpdateNewsRequest;
use App\Domains\Management\Models\News\News;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\QueryBuilder;

/**
 * @group News Management
 *
 * APIs for managing parameter_states
 */
class NewsController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function index(): JsonResponse
    {
        $Newss = QueryBuilder::for(News::class)
            ->allowedFields([
                'title',
                'news',
                'is_active',
                'created_by',
                'updated_by',
            ])
            ->allowedFilters([
                'title',
                AllowedFilter::exact('is_active'),
            ])
            ->allowedSorts([
                'id',
                'created_at',
                'updated_at',
            ])
            ->jsonPaginate();

        return response()->json($Newss);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \App\Domains\Management\Http\Requests\News\StoreNewsRequest  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(StoreNewsRequest $request): JsonResponse
    {
        $this->authorize('create', News::class);

        $validated = $request->validated();
        $News = News::create($validated);

        return response()->json($News, 201);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Domains\Management\Models\News\News  $News
     * @return \Illuminate\Http\JsonResponse
     */
    public function show(News $News): JsonResponse
    {
        return response()->json($News);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \App\Domains\Management\Http\Requests\News\UpdateNewsRequest  $request
     * @param  \App\Domains\Management\Models\News\News  $News
     * @return \Illuminate\Http\JsonResponse
     */
    public function update(UpdateNewsRequest $request, News $News): JsonResponse
    {
        $this->authorize('update', $News);

        $validated = $request->validated();
        $News->update($validated);

        return response()->json($News);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Domains\Management\Models\News\News  $News
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy(News $News): JsonResponse
    {
        $this->authorize('delete', $News);

        return response()->json($News->delete(), 204);
    }
}
