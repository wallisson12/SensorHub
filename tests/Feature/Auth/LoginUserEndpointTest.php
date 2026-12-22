<?php

declare(strict_types=1);

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class LoginUserEndpointTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test login with credentials that do not match any user.
     */
    #[Test]
    public function login_with_invalid_credentials(): void
    {
        $this->postJson('/api/v1/auth/login', [
            'email' => 'invalid@example.com',
            'password' => 'invalidpassword',
        ])->assertUnauthorized();
    }

    /**
     * Test login validation for missing credentials.
     */
    #[Test]
    public function login_requires_email_and_password(): void
    {
        $this->postJson('/api/v1/auth/login', [])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['email', 'password']);
    }

    /**
     * Test login with the email of an existing user and an incorrect password.
     */
    #[Test]
    public function login_rejects_an_incorrect_password(): void
    {
        User::factory()->create([
            'email' => 'test@example.com',
            'password' => 'Password123!',
        ]);

        $this->postJson('/api/v1/auth/login', [
            'email' => 'test@example.com',
            'password' => 'WrongPassword123!',
        ])->assertUnauthorized();
    }

    /**
     * Test login with valid credentials and verify the response.
     */
    #[Test]
    public function login_with_valid_credentials(): void
    {
        $user = User::factory()->create([
            'email' => 'test@example.com',
            'password' => 'Password123!',
        ]);

        $this->postJson('/api/v1/auth/login', [
            'email' => 'test@example.com',
            'password' => 'Password123!',
        ])
            ->assertOk()
            ->assertJsonStructure([
                'token',
                'user' => [
                    'id',
                    'name',
                    'email',
                ],
            ])
            ->assertJsonPath('user.id', $user->id)
            ->assertJsonPath('user.email', 'test@example.com');
    }
}
