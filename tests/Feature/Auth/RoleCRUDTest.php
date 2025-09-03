<?php

namespace Tests\Feature\Auth;

use App\Domains\Auth\Models\User\User;
use Illuminate\Foundation\Testing\DatabaseMigrations;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Passport\Client;
use Laravel\Passport\Passport;
use Tests\TestCase;

class RoleCRUDTest extends TestCase
{
    use RefreshDatabase, DatabaseMigrations;

    /**
     * Test user can get roles using bearer token.
     *
     * @return void
     */
    public function test_user_can_get_roles_using_bearer_token(): void
    {
        $token = $this->authenticate();

        $response = $this->withHeaders([
            'Authorization' => 'Bearer '.$token,
        ])->getJson(route('roles.index'));

        dd($response);

        $response->assertStatus(200);
    }

    /**
     * Generate password client.
     *
     * @return \Laravel\Passport\Client
     */
    private function generatePasswordClient(): Client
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

    /**
     * Authenticate user.
     *
     * @return string
     */
    private function authenticate(): string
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

        $token = json_decode($response->getContent())->access_token;

        return $token;
    }
}
