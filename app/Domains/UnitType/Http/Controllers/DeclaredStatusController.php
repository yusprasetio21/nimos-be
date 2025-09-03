<?php

declare(strict_types=1);

namespace App\Domains\UnitType\Http\Controllers;

use App\Domains\UnitType\Http\Requests\DeclaredStatus\StoreDeclaredStatusRequest;
use App\Domains\UnitType\Http\Requests\DeclaredStatus\UpdateDeclaredStatusRequest;
use App\Domains\UnitType\Http\Resources\DeclaredStatusResource;
use App\Domains\UnitType\Models\DeclaredStatus\DeclaredStatus;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * @group DeclaredStatus Management
 *
 * APIs for managing decl_status_types
 */
class DeclaredStatusController extends Controller
{
    /**
     * Create the controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->authorizeResource(DeclaredStatus::class, 'declared_status');
    }

    /**
     * Display a listing of the resource.
     *
     * @param  Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function index(Request $request): JsonResponse
    {
        /** @var array|null $queryFilter */
        $queryFilter = $request->query('filter');
        $lang = (gettype($queryFilter) === 'array' && array_key_exists('lang', $queryFilter)) ? $queryFilter['lang'] : false;

        $query = DeclaredStatus::all();

        if ($lang !== false && ($lang == 'id' || $lang == 'en')) {
            return response()->json(
                /** @var string $lang */
                $query->map(function ($item) use ($lang) {
                    /** @var DeclaredStatus $declaredStatus */
                    $declaredStatus = $item;

                    return [
                        'id' => $declaredStatus->id,
                        'notation' => $declaredStatus->notation,
                        'name' => $declaredStatus->getTranslation('name', $lang),
                        'description' => $declaredStatus->getTranslation('description', $lang),
                    ];
                })
            );
        }

        return response()->json(DeclaredStatusResource::collection($query));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \App\Domains\UnitType\Http\Requests\DeclaredStatus\StoreDeclaredStatusRequest  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(StoreDeclaredStatusRequest $request): JsonResponse
    {
        $validated = $request->validated();
        $declaredStatus = DeclaredStatus::create($validated);

        return response()->json($declaredStatus, 201);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Domains\UnitType\Models\DeclaredStatus\DeclaredStatus  $declaredStatus
     * @return \Illuminate\Http\JsonResponse
     */
    public function show(DeclaredStatus $declaredStatus): JsonResponse
    {
        return response()->json($declaredStatus);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \App\Domains\UnitType\Http\Requests\DeclaredStatus\UpdateDeclaredStatusRequest  $request
     * @param  \App\Domains\UnitType\Models\DeclaredStatus\DeclaredStatus  $declaredStatus
     * @return \Illuminate\Http\JsonResponse
     */
    public function update(UpdateDeclaredStatusRequest $request, DeclaredStatus $declaredStatus): JsonResponse
    {
        $validated = $request->validated();
        $declaredStatus->update($validated);

        return response()->json($declaredStatus);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Domains\UnitType\Models\DeclaredStatus\DeclaredStatus  $declaredStatus
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy(DeclaredStatus $declaredStatus): JsonResponse
    {
        $declaredStatus->delete();

        return response()->json(null, 204);
    }
}
