<?php

declare(strict_types=1);

namespace App\Domains\Location\Http\Controllers;

use App\Domains\Location\Http\Requests\Coordinate\StoreCoordinateRequest;
use App\Domains\Location\Http\Requests\Coordinate\UpdateCoordinateRequest;
use App\Domains\Location\Models\Coordinate\Coordinate;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;

/**
 * @group Coordinate Management
 *
 * APIs for managing coordinates
 */
class CoordinateController extends Controller
{
    /**
     * Create the controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->authorizeResource(Coordinate::class, 'coordinate');
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function index(): JsonResponse
    {
        $coordinates = Coordinate::all();

        return response()->json($coordinates);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \App\Domains\Location\Http\Requests\Coordinate\StoreCoordinateRequest  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(StoreCoordinateRequest $request): JsonResponse
    {
        $validated = $request->validated();
        $coordinate = Coordinate::create($validated);

        return response()->json($coordinate, 201);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Domains\Location\Models\Coordinate\Coordinate  $coordinate
     * @return \Illuminate\Http\JsonResponse
     */
    public function show(Coordinate $coordinate): JsonResponse
    {
        return response()->json($coordinate);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \App\Domains\Location\Http\Requests\Coordinate\UpdateCoordinateRequest  $request
     * @param  \App\Domains\Location\Models\Coordinate\Coordinate  $coordinate
     * @return \Illuminate\Http\JsonResponse
     */
    public function update(UpdateCoordinateRequest $request, Coordinate $coordinate): JsonResponse
    {
        $validated = $request->validated();
        $coordinate->update($validated);

        return response()->json($coordinate);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Domains\Location\Models\Coordinate\Coordinate  $coordinate
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy(Coordinate $coordinate): JsonResponse
    {
        return response()->json($coordinate->delete(), 204);
    }

    /**
     * Restore the specified resource.
     *
     * @param  \App\Domains\Location\Models\Coordinate\Coordinate  $coordinate
     * @return \Illuminate\Http\JsonResponse
     */
    public function restore(Coordinate $coordinate): JsonResponse
    {
        return response()->json($coordinate->restore(), 200);
    }

    /**
     * Permanently delete the specified resource.
     *
     * @param  \App\Domains\Location\Models\Coordinate\Coordinate  $coordinate
     * @return \Illuminate\Http\JsonResponse
     */
    public function forceDelete(Coordinate $coordinate): JsonResponse
    {
        return response()->json($coordinate->forceDelete(), 204);
    }
}
