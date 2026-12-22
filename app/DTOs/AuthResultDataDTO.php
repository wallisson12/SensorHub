<?php

declare(strict_types=1);

namespace App\DTOs;

use App\Models\User;

readonly class AuthResultDataDTO
{
    public function __construct(public string $token, public User $user) {}
}
