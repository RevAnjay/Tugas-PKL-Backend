<?php

namespace App\Services;

use App\Helpers\ResponseHelper;
use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use App\Http\Resources\UserResource;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class UserService
{
    public function handleRegister(RegisterRequest $request)
    {
        $validated = $request->validated();
        $validated['password'] = Hash::make($request->password);

        $user = User::create($validated);

        return (object) [
            'user' => New UserResource($user),
            'token' => $user->createToken('auth-token')->plainTextToken,
        ];
    }

    public function handleLogin(LoginRequest $request)
    {
        $validated = $request->validated();

        if (!Auth::attempt($validated)) return ResponseHelper::error(null, 'gagal login', Response::HTTP_UNAUTHORIZED);
        $user = Auth::user();

        return (object) [
            'user' => New UserResource($user),
            'token' => $user->createToken('auth-token')->plainTextToken,
        ];
    }

}
