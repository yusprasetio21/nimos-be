<?php

declare(strict_types=1);

namespace App\Domains\Location\Http\Controllers;

use App\Domains\Location\Http\Requests\PostalCode\StorePostalCodeRequest;
use App\Domains\Location\Http\Requests\PostalCode\UpdatePostalCodeRequest;
use App\Domains\Location\Models\PostalCode\PostalCode;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;

/**
 * @group PostalCode Management
 *
 * APIs for managing postal_codes
 */
class PostalCodeController extends Controller
{
    /**
     * Create the controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->authorizeResource(PostalCode::class, 'postal_code');
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function index(): JsonResponse
    {
        $postalCodes = PostalCode::with('villages')->get();

        return response()->json($postalCodes);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \App\Domains\Location\Http\Requests\PostalCode\StorePostalCodeRequest  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(StorePostalCodeRequest $request): JsonResponse
    {
        $validated = $request->validated();
        $postalCode = PostalCode::create($validated);

        return response()->json($postalCode, 201);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Domains\Location\Models\PostalCode\PostalCode  $postalCode
     * @return \Illuminate\Http\JsonResponse
     */
    public function show(PostalCode $postalCode): JsonResponse
    {
        return response()->json($postalCode);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \App\Domains\Location\Http\Requests\PostalCode\UpdatePostalCodeRequest  $request
     * @param  \App\Domains\Location\Models\PostalCode\PostalCode  $postalCode
     * @return \Illuminate\Http\JsonResponse
     */
    public function update(UpdatePostalCodeRequest $request, PostalCode $postalCode): JsonResponse
    {
        $validated = $request->validated();
        $postalCode->update($validated);

        return response()->json($postalCode);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Domains\Location\Models\PostalCode\PostalCode  $postalCode
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy(PostalCode $postalCode): JsonResponse
    {
        return response()->json($postalCode->delete(), 204);
    }
}
