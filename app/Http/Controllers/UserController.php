<?php

namespace App\Http\Controllers;

use App\Helpers\ResponseHelper;
use App\Http\Requests\AssignRoleRequest;
use App\Http\Resources\UserResource;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function delete()
    {

    }

    public function assignRole(AssignRoleRequest $request, User $user)
    {
        try {
            $user->assignRole($request->role);
            return ResponseHelper::success($user, "berhasil menambahkan role");
        } catch (\Throwable $thrw) {
            return ResponseHelper::error(null, $thrw->getMessage());
        }
    }

    public function giveRolePermission(Request $request)
    {
        try {

        } catch (\Throwable $thrw) {
            return ResponseHelper::error(null, $thrw);
        }
    }

    public function getUserData(User $user)
    {
        try {
            return ResponseHelper::success(new UserResource($user), "berhasil mengambil data dengan nama {$user->nama}");
        } catch (\Throwable $thrw) {
            return ResponseHelper::error(null, $thrw->getMessage());
        }
    }
}
