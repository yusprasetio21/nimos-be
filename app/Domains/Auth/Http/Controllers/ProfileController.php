<?php

declare(strict_types=1);

namespace App\Domains\Auth\Http\Controllers;

use App\Domains\Auth\Http\Resources\ProfileResource;
use App\Domains\Auth\Models\User\User;
use App\Domains\Reference\Models\Phone\Phone;
use App\Http\Controllers\Controller;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class ProfileController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function index(): JsonResponse
    {
        /** @var User $user */
        $user = auth()->user();

        $result = new ProfileResource($user->load(['phone']));

        return response()->json($result);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function update(Request $request, int $id): JsonResponse
    {
        $user = User::find($id);
        $validator = Validator::make($request->all(), [
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'category' => ['nullable', 'integer'],
            'organization_id' => ['nullable', 'integer'],
            'email_organization' => ['nullable', 'string', 'email', 'max:255'],
            'document' => ['nullable', 'file', 'mimes:pdf,jpg,png'],
        ]);

        $validated = $validator->validated();

        if ($user instanceof User) {
            $user->name = $validated['name'] ?? $user->name;
            $user->email = $validated['email'] ?? $user->email;
            $user->email_organization = $validated['email_organization'] ?? $user->email_organization;
            $user->category = $validated['category'] ?? $user->category;
            $user->organization_id = $validated['organization_id'] ?? $user->organization_id;

            if ($user->isDirty()) {
                $user->save();
            }

            if ($user->phone instanceof Phone) {
                $user->phone->number = $validated['phone'];

                if ($user->phone->isDirty()) {
                    $user->phone->save();
                }
            }

            if (array_key_exists('document', $validated) && $validated['document'] !== null) {
                $user->addMedia($validated['document'])->toMediaCollection('user_document');
            }
        }

        return response()->json($user);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     *
     * @throws ValidationException
     */
    public function changePassword(Request $request, int $id): JsonResponse
    {
        $user = User::findOrFail($id);

        $validator = Validator::make(
            data: $request->all(),
            rules: [
                'previousPassword' => 'current_password',
                'newPassword' => 'required|min:8',
                'repeatPassword' => 'required|same:newPassword',
            ],
            messages: [
                'current_password' => 'The :attribute has to match current valid password',
            ]
        );

        $validated = $validator->validated();

        $user->forceFill([
            'password' => Hash::make($validated['newPassword']),
        ])->save();

        event(new PasswordReset($user));

        return response()->json(['status' => __(Password::PASSWORD_RESET)]);
    }
}
