<?php

declare(strict_types=1);

namespace App\Actions;

use App\Models\User;

class LogoutUserAction
{
    /**
     * Revoking the user's token
     */
    public function handle(User $user): void
    {
        $accessToken = $user->currentAccessToken();
        $accessToken->delete();
    }
}
