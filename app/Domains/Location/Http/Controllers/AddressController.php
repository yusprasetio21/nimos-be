<?php

declare(strict_types=1);

namespace App\Domains\Location\Http\Controllers;

use App\Domains\Location\Http\Requests\Address\StoreAddressRequest;
use App\Domains\Location\Http\Requests\Address\UpdateAddressRequest;
use App\Domains\Location\Models\Address\Address;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;

/**
 * @group Address Management
 *
 * APIs for managing addresses
 */
class AddressController extends Controller
{
    /**
     * Create the controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->authorizeResource(Address::class, 'address');
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function index(): JsonResponse
    {
        $addresses = Address::with('postalCode')->get();

        return response()->json($addresses);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \App\Domains\Location\Http\Requests\Address\StoreAddressRequest  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(StoreAddressRequest $request): JsonResponse
    {
        $validated = $request->validated();
        $address = Address::create($validated);

        return response()->json($address, 201);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Domains\Location\Models\Address\Address  $address
     * @return \Illuminate\Http\JsonResponse
     */
    public function show(Address $address): JsonResponse
    {
        return response()->json($address);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \App\Domains\Location\Http\Requests\Address\UpdateAddressRequest  $request
     * @param  \App\Domains\Location\Models\Address\Address  $address
     * @return \Illuminate\Http\JsonResponse
     */
    public function update(UpdateAddressRequest $request, Address $address): JsonResponse
    {
        $validated = $request->validated();
        $address->update($validated);

        return response()->json($address);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Domains\Location\Models\Address\Address  $address
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy(Address $address): JsonResponse
    {
        return response()->json($address->delete(), 204);
    }

    /**
     * Restore the specified resource.
     *
     * @param  \App\Domains\Location\Models\Address\Address  $address
     * @return \Illuminate\Http\JsonResponse
     */
    public function restore(Address $address): JsonResponse
    {
        return response()->json($address->restore(), 200);
    }

    /**
     * Permanently delete the specified resource.
     *
     * @param  \App\Domains\Location\Models\Address\Address  $address
     * @return \Illuminate\Http\JsonResponse
     */
    public function forceDelete(Address $address): JsonResponse
    {
        return response()->json($address->forceDelete(), 204);
    }
}
