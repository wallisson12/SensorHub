<?php

declare(strict_types=1);

namespace App\Actions;

use App\DTOs\AuthResultDataDTO;
use App\Models\User;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Support\Facades\Hash;

class LoginUserAction
{
    /**
     * Handle the login request
     *
     * @param  array<string, mixed>  $data
     */
    public function handle(array $data): AuthResultDataDTO
    {
        $user = User::firstWhere('email', $data['email']);

        if (
            is_null($user)
            ||
            ! Hash::check($data['password'], $user->password)
        ) {
            throw new AuthenticationException('Invalid credentials');
        }

        $token = $user->createToken('auth_token')->plainTextToken;

        return new AuthResultDataDTO($token, $user);
    }
}
