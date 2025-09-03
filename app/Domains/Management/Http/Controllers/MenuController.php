<?php

declare(strict_types=1);

namespace App\Domains\Management\Http\Controllers;

use App\Domains\Management\Http\Requests\Menu\StoreMenuRequest;
use App\Domains\Management\Http\Requests\Menu\UpdateMenuRequest;
use App\Domains\Management\Models\Menu\Menu;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;

/**
 * @group Menu Management
 *
 * APIs for managing menus
 */
class MenuController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->authorizeResource(Menu::class, 'menu');
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function index(): JsonResponse
    {
        $menus = Menu::with('children')->get();

        return response()->json($menus);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \App\Domains\Management\Http\Requests\Menu\StoreMenuRequest  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(StoreMenuRequest $request): JsonResponse
    {
        $validated = $request->validated();
        $menu = Menu::create($validated);

        return response()->json($menu, 201);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Domains\Management\Models\Menu\Menu  $menu
     * @return \Illuminate\Http\JsonResponse
     */
    public function show(Menu $menu): JsonResponse
    {
        return response()->json($menu);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \App\Domains\Management\Http\Requests\Menu\UpdateMenuRequest  $request
     * @param  \App\Domains\Management\Models\Menu\Menu  $menu
     * @return \Illuminate\Http\JsonResponse
     */
    public function update(UpdateMenuRequest $request, Menu $menu): JsonResponse
    {
        $validated = $request->validated();
        $menu->update($validated);

        return response()->json($menu);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Domains\Management\Models\Menu\Menu  $menu
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy(Menu $menu): JsonResponse
    {
        $menu->delete();

        return response()->json(null, 204);
    }

    /**
     * Restore the specified resource.
     *
     * @param  \App\Domains\Management\Models\Menu\Menu  $menu
     * @return \Illuminate\Http\JsonResponse
     */
    public function restore(Menu $menu): JsonResponse
    {
        return response()->json($menu->restore(), 200);
    }

    /**
     * Permanently delete the specified resource.
     *
     * @param  \App\Domains\Management\Models\Menu\Menu  $menu
     * @return \Illuminate\Http\JsonResponse
     */
    public function forceDelete(Menu $menu): JsonResponse
    {
        return response()->json($menu->forceDelete(), 204);
    }
}
