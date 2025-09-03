<?php

declare(strict_types=1);

namespace App\Domains\Reference\Http\Controllers;

use App\Domains\Location\Models\Address\Address;
use App\Domains\Reference\Http\Requests\Organization\StoreOrganizationRequest;
use App\Domains\Reference\Http\Requests\Organization\UpdateOrganizationRequest;
use App\Domains\Reference\Http\Resources\OrganizationListResource;
use App\Domains\Reference\Models\Contact\Contact;
use App\Domains\Reference\Models\Organization\Organization;
use App\Domains\Reference\Models\Phone\Phone;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Validator;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\QueryBuilder;

/**
 * @group Organization Management
 *
 * APIs for managing organizations
 */
class OrganizationController extends Controller
{
    /**
     * Create the controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->authorizeResource(Organization::class, 'organization');
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function index(): JsonResponse
    {
        $organizations = QueryBuilder::for(Organization::class)
            ->allowedFilters([
                'long_name',
                'short_name',
                AllowedFilter::exact('category'),
                AllowedFilter::exact('id'),
                AllowedFilter::trashed(),
            ])
            ->allowedSorts(['id', 'long_name', 'short_name'])
            ->allowedFields([
                'id',
                'long_name',
                'short_name',
                'url',
                'category',
                'country_id',
                'is_active',
                'is_oscar',
            ])
            ->with([
                'users',
                'stationSupervisingOrganizations',
            ])
            ->jsonPaginate();

        return response()->json($organizations);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \App\Domains\Reference\Http\Requests\Organization\StoreOrganizationRequest  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(StoreOrganizationRequest $request): JsonResponse
    {
        $validated = $request->validated();
        $organization = Organization::create([
            'long_name' => $validated['long_name'],
            'short_name' => $validated['short_name'],
            'url' => $validated['url'],
            'category' => $validated['category'],
            'country_id' => $validated['country_id'],
            'is_active' => $validated['is_active'],
            'is_oscar' => $validated['is_oscar'],
        ]);

        if (array_key_exists('phone', $validated) && $validated['phone'] !== null) {
            $organization->phone()->save(new Phone(['number' => $validated['phone']]));
        }

        // if (
        //     (array_key_exists('pic_contact', $validated) && $validated['pic_contact'] !== []) ||
        //     (array_key_exists('pic_email', $validated) && $validated['pic_email'] !== [])
        // ) {
        //     $organization->contact()->save(new Contact([
        //         'name' => $validated['pic_contact'],
        //         'email' => $validated['pic_email'],
        //     ]));
        // }

        if (array_key_exists('address', $validated) && $validated['address'] !== null) {
            $organization->address()->save(new Address(['address' => $validated['address']]));
        }

        return response()->json($organization, Response::HTTP_CREATED);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Domains\Reference\Models\Organization\Organization  $organization
     * @return \Illuminate\Http\JsonResponse
     */
    public function show(Organization $organization): JsonResponse
    {
        $resource = new OrganizationListResource($organization->load(['phone', 'address', 'contact']));

        return response()->json($resource);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \App\Domains\Reference\Http\Requests\Organization\UpdateOrganizationRequest  $request
     * @param  \App\Domains\Reference\Models\Organization\Organization  $organization
     * @return \Illuminate\Http\JsonResponse
     */
    public function update(UpdateOrganizationRequest $request, Organization $organization): JsonResponse
    {
        $validated = $request->validated();
        $organization->update([
            'long_name' => $validated['long_name'],
            'short_name' => $validated['short_name'],
            'url' => $validated['url'],
            'category' => $validated['category'],
            'country_id' => $validated['country_id'],
            'is_active' => $validated['is_active'],
            'is_oscar' => $validated['is_oscar'],
        ]);

        if (array_key_exists('phone', $validated) && $validated['phone'] !== null) {
            if ($organization->phone !== null) {
                $organization->phone->number = $validated['phone'];
                $organization->phone->save();
            } else {
                $organization->phone()->save(new Phone([
                    'number' => $validated['phone'],
                ]));
            }
        }

        // if (
        //     (array_key_exists('pic_contact', $validated) && $validated['pic_contact'] !== []) ||
        //     (array_key_exists('pic_email', $validated) && $validated['pic_email'] !== [])
        // ) {
        //     if ($organization->contact !== null) {
        //         $organization->contact->name = $validated['pic_contact'];
        //         $organization->contact->email = $validated['pic_email'];
        //         $organization->contact->save();
        //     } else {
        //         $organization->contact()->save(new Contact([
        //             'name' => $validated['pic_contact'],
        //             'email' => $validated['pic_email'],
        //         ]));
        //     }
        // }

        if (array_key_exists('address', $validated) && $validated['address'] !== null) {
            if ($organization->address !== null) {
                /** @var \App\Domains\Location\Models\Address\Address $address */
                $address = $organization->address;
                $address->save([
                    'address' => $validated['address'],
                ]);
            } else {
                $organization->address()->save(new Address([
                    'address' => $validated['address'],
                ]));
            }
        }

        return response()->json($organization, Response::HTTP_OK);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Domains\Reference\Models\Organization\Organization  $organization
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy(Organization $organization): JsonResponse
    {
        return response()->json($organization->delete(), Response::HTTP_NO_CONTENT);
    }

    /**
     * Remove Organization collection by id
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
        Organization::whereIn('id', $validated['data'])->delete();

        return response()->json($request['data'], Response::HTTP_NO_CONTENT);
    }
}
