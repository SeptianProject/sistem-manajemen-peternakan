<?php

namespace App\Http\Controllers\Api\Auth;

use App\Http\Controllers\Controller;
use App\Modules\Auth\Http\Requests\RegisterRequest;
use App\Modules\Identity\Models\User;
use Illuminate\Http\JsonResponse;

class RegisterController extends Controller
{
    public function __invoke(RegisterRequest $request): JsonResponse
    {
        $user = User::create([
            ...$request->safe()->only(['nama', 'no_telp', 'username', 'password']),
            'role' => 'pengepul',
            'status' => 'aktif',
        ]);

        return response()->json([
            'access_token' => $user->createToken('auth-token')->plainTextToken,
            'token_type' => 'Bearer',
            'user' => $user->only(['id', 'nama', 'username', 'role']),
        ], 201);
    }
}
