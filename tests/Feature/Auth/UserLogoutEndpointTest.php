<?php

declare(strict_types=1);

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class UserLogoutEndpointTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test that the user logout endpoint requires authentication
     */
    #[Test]
    public function user_logout_without_authentication(): void
    {
        $response = $this->postJson('/api/v1/auth/logout');
        $response->assertUnauthorized();
    }

    /**
     * Test that the user logout endpoint revokes the user's token
     */
    #[Test]
    public function user_logout_with_authentication(): void
    {
        $user = User::factory()->create();
        $token = $user->createToken('test-token')->plainTextToken;

        // With the token
        $response = $this->withHeaders([
            'Authorization' => 'Bearer '.$token,
        ])->postJson('/api/v1/auth/logout');

        $response->assertOk();

        // Check if the token is revoked
        $this->assertDatabaseMissing('personal_access_tokens', [
            'token' => hash('sha256', explode('|', $token)[1]),
        ]);

        // Reset the authentication guard to avoid reusing the user resolved in the logout request.
        auth()->forgetGuards();

        // Without the token
        $response = $this->withHeaders([
            'Authorization' => 'Bearer '.$token,
        ])->getJson('/api/v1/user');

        $response->assertUnauthorized();

    }
}
