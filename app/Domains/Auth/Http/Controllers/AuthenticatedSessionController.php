<?php

declare(strict_types=1);

namespace App\Domains\Auth\Http\Controllers;

use App\Domains\Auth\Http\Requests\LoginRequest;
use App\Http\Controllers\Controller;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * @group User login and logout
 *
 * APIs for managing user login and logout
 */
class AuthenticatedSessionController extends Controller
{
    /**
     * Handle an incoming authentication request.
     *
     * @unauthenticated
     */
    public function store(LoginRequest $request): JsonResponse
    {
        $request->authenticate();

        try {
            /** @var \App\Domains\Auth\Models\User\User */
            $user = $request->user();
        } catch (ModelNotFoundException $exception) {
            // report($exception);

            return response()->json([
                'message' => $exception->getMessage(),
            ], 404);
        }

        $token = $user->createToken('Password Grant Client')->accessToken;

        return response()->json([
            'token' => $token,
            'message' => 'You are successfully authenticated.',
        ]);
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): JsonResponse
    {
        /** @var \App\Domains\Auth\Models\User\User */
        $user = $request->user();

        /** @var \Laravel\Passport\Token */
        $token = $user->token();

        $token->revoke();

        return response()->json([
            'message' => 'Your session has been terminated.',
        ]);
    }
}
