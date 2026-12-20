<?php

declare(strict_types=1);

namespace App\Actions;

use App\DTOs\AuthResultDataDTO;
use App\Models\User;

class RegisterUserAction
{
    /**
     * Register a new user.
     *
     * @param  array<string, mixed>  $data
     */
    public function handle(array $data): AuthResultDataDTO
    {
        // Create a new user
        $user = User::create($data);

        // Create a new token for the user
        $token = $user->createToken('auth_token')->plainTextToken;

        return new AuthResultDataDTO($token, $user);
    }
}
