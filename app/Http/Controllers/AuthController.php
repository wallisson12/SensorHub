<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Actions\LoginUserAction;
use App\Actions\LogoutUserAction;
use App\Actions\RegisterUserAction;
use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use App\Http\Resources\UserResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function login(LoginRequest $request, LoginUserAction $loginUserAction): JsonResponse
    {
        $loginData = $request->validated();
        $resultDTO = $loginUserAction->handle($loginData);

        return response()->json([
            'token' => $resultDTO->token,
            'user' => UserResource::make($resultDTO->user),
        ], 200);
    }

    public function register(RegisterRequest $request, RegisterUserAction $registerUserAction): JsonResponse
    {
        // Validate the request data
        $userData = $request->validated();

        // Pass the validated data to the RegisterUserAction
        $resultDTO = $registerUserAction->handle($userData);

        // Return the response with the user data and token
        return response()->json([
            'token' => $resultDTO->token,
            'user' => UserResource::make($resultDTO->user),
        ], 201);
    }

    /**
     * Logout the authenticated user
     */
    public function logout(Request $request, LogoutUserAction $logoutUserAction): JsonResponse
    {
        $logoutUserAction->handle($request->user());

        return response()->json([
            'message' => 'Logged out successfully',
        ], 200);
    }
}
