<?php

namespace App\Http\Controllers;

use App\Helpers\ResponseHelper;
use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use App\Services\UserService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use DB;
use Symfony\Component\HttpFoundation\Response;

class AuthController extends Controller
{

    private UserService $userService;

    public function __construct(UserService $userService)
    {
        $this->userService = $userService;
    }

    public function register(RegisterRequest $request)
    {
        DB::beginTransaction();
        try {
            $data = $this->userService->handleRegister($request);

            DB::commit();
            return ResponseHelper::success($data, 'berhasil register');
        } catch (\Throwable $thrw) {
            DB::rollBack();
            return ResponseHelper::error(message: $thrw->getMessage());
        }
    }

    public function login(LoginRequest $request)
    {
        try {
            return ResponseHelper::success($this->userService->handleLogin($request), 'berhasil login');
        } catch (\Throwable $thrw) {
            return ResponseHelper::error(null, $thrw->getMessage(), Response::HTTP_UNAUTHORIZED);
        }
    }

    public function logout()
    {
        try {
            $user = Auth::user();
            $user->currentAccessToken()->delete();
            return ResponseHelper::success(null, 'berhasil logout');
        } catch (\Throwable $thrw) {
            return ResponseHelper::error($thrw->getMessage());
        }
    }
}
