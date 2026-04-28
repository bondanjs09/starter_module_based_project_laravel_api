<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\UserService;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function __construct(
        protected UserService $userService
    ) {}

    public function index()
    {
        $users = $this->userService->getAll();

        return response()->json([
            'message' => 'List users',
            'data' => $users
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'username' => [
                'required',
                'string',
                'max:100',
                'regex:/^[A-Za-z0-9_]+$/',
                'unique:mba_masterdata_users_tbl,username'
            ],
            'password' => [
                'required',
                'string',
                'min:6'
            ],
        ]);

        $user = $this->userService->create($request->all());

        return response()->json([
            'message' => 'User berhasil dibuat',
            'data' => $user
        ], 201);
    }

    public function show($id)
    {
        $user = $this->userService->getById($id);

        if (!$user) {
            return response()->json([
                'message' => 'User tidak ditemukan'
            ], 404);
        }

        return response()->json([
            'message' => 'Detail user',
            'data' => $user
        ]);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'username' => [
                'sometimes',
                'string',
                'max:100',
                'regex:/^[A-Za-z0-9_]+$/',
                Rule::unique('mba_masterdata_users_tbl', 'username')->ignore($id)
            ],
            'password' => [
                'sometimes',
                'string',
                'min:6'
            ],
            'is_active' => ['sometimes', 'boolean']
        ]);

        $user = $this->userService->update($id, $request->all());

        if (!$user) {
            return response()->json([
                'message' => 'User tidak ditemukan'
            ], 404);
        }

        return response()->json([
            'message' => 'User berhasil diupdate',
            'data' => $user
        ]);
    }

    public function destroy($id)
    {
        $deleted = $this->userService->delete($id);

        if (!$deleted) {
            return response()->json([
                'message' => 'User tidak ditemukan'
            ], 404);
        }

        return response()->json([
            'message' => 'User berhasil dihapus'
        ]);
    }
}
