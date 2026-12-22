<?php

declare(strict_types=1);

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class UserEndpointTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test that the user endpoint requires authentication
     */
    #[Test]
    public function user_endpoint_requires_authentication(): void
    {
        // Make a GET request to user endpoint
        $response = $this->getJson('/api/v1/user');

        // The response should be 401 else the test will fail
        $response->assertStatus(401);
    }

    /**
     * Test that the user endpoint return the authenticated user
     */
    #[Test]
    public function user_endpoint_with_authentication(): void
    {
        $user = User::factory()->create();
        $token = $user->createToken('test-token')->plainTextToken;

        $response = $this->withHeaders([
            'Authorization' => 'Bearer '.$token,
        ])->getJson('/api/v1/user');

        $response->assertOk()->assertExactJson([
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
            ],
        ]);

    }
}
