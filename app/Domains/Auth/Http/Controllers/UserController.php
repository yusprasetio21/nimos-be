<?php

declare(strict_types=1);

namespace App\Domains\Auth\Http\Controllers;

use App\Domains\Auth\Events\AdminGeneratedUser;
use App\Domains\Auth\Http\Requests\Users\StoreUserRequest;
use App\Domains\Auth\Http\Requests\Users\UpdateUserRequest;
use App\Domains\Auth\Http\Resources\UserShowResource;
use App\Domains\Auth\Models\User\User;
use App\Domains\Reference\Models\Phone\Phone;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\QueryBuilder;

/**
 * @group User management
 *
 * APIs for managing users
 */
class UserController extends Controller
{
    /**
     * Create the controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->authorizeResource(User::class, 'user');
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function index(): JsonResponse
    {
        $query = QueryBuilder::for(User::class)
            ->allowedFields([
                'id',
                'name',
                'email',
                'email_organization',
                'category',
                'is_active',
                'organization.id',
                'phone.number',
                'roles.id',
                'roles.name',
            ])
            ->allowedFilters([
                'name', 'email', 'phone.number', 'email_organization',
                AllowedFilter::exact('id'),
                AllowedFilter::exact('category'),
                AllowedFilter::exact('is_active'),
                AllowedFilter::exact('organization.id'),
                AllowedFilter::exact('roles.id'),
                AllowedFilter::trashed(),
            ])
            ->allowedSorts([
                'id',
                'name',
                'email',
                'email_organization',
                'category',
                'is_active',
                'phone.id',
                'phone.number',
                'organization.id',
            ])
            ->allowedIncludes([
                'permissions',
                'parent',
                'children',
            ])
            ->with('media', 'phone', 'organization', 'organization.users', 'roles')
            ->jsonPaginate();

        return response()->json($query);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \App\Domains\Auth\Http\Requests\Users\StoreUserRequest  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(StoreUserRequest $request): JsonResponse
    {
        $validated = $request->validated();
        $password = Str::random(8);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'category' => $validated['category'],
            'organization_id' => $validated['organization_id'],
            'email_organization' => $validated['email_organization'],
            'password' => Hash::make($password),
            'is_active' => $validated['is_active'],
        ]);

        if (array_key_exists('phone', $validated) && $validated['phone'] !== null) {
            $user->phone()->save(new Phone(['number' => $validated['phone']]));
        }

        if (array_key_exists('document', $validated) && $validated['document'] !== null) {
            $user
                ->addMedia($request->document)
                ->toMediaCollection('user_document');
        }

        if (array_key_exists('role_id', $validated) && $validated['role_id'] !== null) {
            $user->assignRole($validated['role_id']);
        }

        event(new AdminGeneratedUser($user, $password));

        return response()->json($user->load('organization'), Response::HTTP_CREATED);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Domains\Auth\Models\User\User  $user
     * @return \Illuminate\Http\JsonResponse
     */
    public function show(User $user): JsonResponse
    {
        $query = new UserShowResource($user->load(
            'phone',
            'organization',
            'roles',
            'media'
        ));

        return response()->json($query);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \App\Domains\Auth\Http\Requests\Users\UpdateUserRequest  $request
     * @param  \App\Domains\Auth\Models\User\User  $user
     * @return \Illuminate\Http\JsonResponse
     */
    public function update(UpdateUserRequest $request, User $user): JsonResponse
    {
        $oldEmail = $user->email;
        $password = Str::random(8);

        $validated = $request->validated();
        $user->update([
            'name' => $validated['name'] ?? $user->name,
            'email' => $validated['email'] ?? $user->email,
            'category' => $validated['category'] ?? $user->category,
            'organization_id' => $validated['organization_id'] ?? $user->organization_id,
            'email_organization' => $validated['email_organization'] ?? $user->email_organization,
            'is_active' => $validated['is_active'] ?? 0,
        ]);

        if (array_key_exists('phone', $validated) && $validated['phone'] !== null) {
            if ($user->phone !== null) {
                $user->phone->number = $validated['phone'];
                $user->phone->save();
            } else {
                $user->phone()->save(new Phone([
                    'number' => $validated['phone'],
                ]));
            }
        }

        if (array_key_exists('document', $validated) && $validated['document'] !== null) {
            $user
                ->addMedia($request->document)
                ->toMediaCollection('user_document');
        }

        if (array_key_exists('role_id', $validated) && $validated['role_id'] !== null) {
            $user->syncRoles($validated['role_id']);
        }

        if (array_key_exists('email', $validated) && $oldEmail !== $validated['email']) {
            event(new AdminGeneratedUser($user, $password));
        }

        return response()->json($user->load('roles', 'organization'));
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Domains\Auth\Models\User\User  $user
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy(User $user): JsonResponse
    {
        $user->email = $user->email.'_deleted_'.Carbon::parse(now())->format('YmdHis');
        $user->save();
        $user->delete();

        return response()->json(null, Response::HTTP_NO_CONTENT);
    }

    /**
     * Remove User collection by id
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function destroyMany(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'data' => ['required', 'array'],
        ]);

        if ($validator->fails()) {
            return response()->json([
                'errors' => $validator->errors(),
                'status' => Response::HTTP_BAD_REQUEST,
            ], Response::HTTP_BAD_REQUEST);
        }

        $validated = $validator->validated();
        User::whereIn('id', $validated['data'])->delete();

        return response()->json($request['data'], Response::HTTP_NO_CONTENT);
    }
}
