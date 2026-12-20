<?php

declare(strict_types=1);

namespace Feature\Auth;

use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class UserEndpointTest extends TestCase
{
    /**
     * Test that the user endpoint requires authentication
     */
    #[Test]
    public function test_user_endpoint_requires_authentication(): void
    {
        $response = $this->getJson('/api/v1/user');

        $response->assertStatus(401);
    }
}
