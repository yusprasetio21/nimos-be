<?php

declare(strict_types=1);

namespace App\Domains\Auth\Http\Controllers;

use App\Domains\Auth\Models\User\User;
use App\Domains\Reference\Models\Organization\Organization;
use App\Domains\Reference\Models\Phone\Phone;
use App\Http\Controllers\Controller;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules;

/**
 * @group User Registration
 *
 * APIs for managing user registration
 */
class RegisteredUserController extends Controller
{
    /**
     * Handle an incoming registration request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'category' => ['nullable', 'integer'],
            'organization_id' => ['nullable', 'integer'],
            'email_organization' => ['nullable', 'string', 'email', 'max:255'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'document' => ['nullable', 'file', 'mimes:pdf,jpg,png'],
        ]);

        $validated = $validator->validated();

        // Get Organization
        /** @var Organization $organization */
        $organization = Organization::find($validated['organization_id']);

        // Check if Organization has PIC
        if ($organization->has_pic_user) {
            return response()->json([
                'errors' => [
                    [
                        'key' => 'registration',
                        'value' => 'Organization already have PIC User',
                    ],
                ],
                'status' => Response::HTTP_UNPROCESSABLE_ENTITY,
            ], Response::HTTP_UNPROCESSABLE_ENTITY);
        }

        User::$auditingDisabled = true;

        /** @var User $user */
        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'email_organization' => $validated['email_organization'],
            'category' => $validated['category'],
            'password' => Hash::make($validated['password']),
            'organization_id' => $validated['organization_id'],
            'is_active' => 1,
        ]);

        $user->phone()->save(new Phone(['number' => $validated['phone']]));

        if ($validated['document'] !== null) {
            $user->addMedia($validated['document'])->toMediaCollection('user_document');
        }

        $user->assignRole('pic');

        event(new Registered($user));

        User::$auditingDisabled = false;

        // Auth::login($user);

        return response()->json([
            'message' => 'Please check your email for a verification link.',
            'status' => Response::HTTP_CREATED,
        ], Response::HTTP_CREATED);
    }
}
