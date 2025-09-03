<?php

declare(strict_types=1);

namespace App\Domains\Auth\Http\Controllers\Lists;

use App\Domains\Auth\Http\Resources\UserListResource;
use App\Domains\Auth\Models\User\User;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\QueryBuilder;

/**
 * @group User List
 *
 * APIs for viewing users list
 *
 * @unauthenticated
 */
class UserListController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function __invoke(): JsonResponse
    {
        $query = QueryBuilder::for(User::class)
            ->allowedFilters([
                'name',
                AllowedFilter::exact('id'),
                AllowedFilter::exact('organization.id'),
            ])
            ->with(
                'roles',
                'phone',
                'stations',
                'stations.address',
                'organization',
            )
            ->get();
        $result = UserListResource::collection($query);

        return response()->json($result);
    }
}
