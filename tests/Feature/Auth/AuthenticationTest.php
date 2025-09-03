<?php

namespace Tests\Feature\Auth;

use App\Domains\Auth\Models\User\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Passport\Passport;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    private function generatePasswordClient()
    {
        Passport::client()->create([
            'name' => 'Password Client',
            'provider' => 'users',
            'secret' => 'secret',
            'redirect' => config('app.url'),
            'personal_access_client' => false,
            'password_client' => true,
            'revoked' => false,
        ]);

        return Passport::client()->first();
    }

    public function test_users_can_authenticate_using_oauth_token(): void
    {
        $token = $this->generatePasswordClient();
        $user = User::factory()->create();

        $response = $this->post(route('passport.token'), [
            'grant_type' => 'password',
            'client_id' => $token->id,
            'client_secret' => $token->secret,
            'username' => $user->email,
            'password' => 'password',
            'scope' => '*',
        ]);

        $response->assertStatus(200);
        $response->assertJsonStructure([
            'token_type',
            'expires_in',
            'access_token',
            'refresh_token',
        ]);

        $user->delete();
        $token->delete();
    }

    public function test_users_can_not_authenticate_with_invalid_password(): void
    {
        $token = $this->generatePasswordClient();
        $user = User::factory()->create();

        $response = $this->post(route('passport.token'), [
            'grant_type' => 'password',
            'client_id' => $token->id,
            'client_secret' => $token->secret,
            'email' => $user->email,
            'password' => 'wrong-password',
            'scope' => '*',
        ]);

        $response->assertStatus(400);
        $user->delete();
        $token->delete();
    }
}
