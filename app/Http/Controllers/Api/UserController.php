<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class UserController extends Controller
{
    // GET /api/users
    // Admin: baca semua data user
    // User: baca data sendiri saja
    public function index(Request $request)
    {
        $user = $request->user();

        if ($user->role === 'admin') {
            $users = User::all();
            return response()->json($users);
        }

        // role user baca data sendiri saja
        return response()->json($user);
    }

    // GET /api/users/{id}
    // Admin bisa baca data siapa saja
    // User hanya bisa baca data sendiri
    public function show(Request $request, $id)
    {
        $user = $request->user();

        if ($user->role === 'admin') {
            $targetUser = User::find($id);
            if (!$targetUser) {
                return response()->json(['message' => 'User tidak ditemukan'], 404);
            }
            return response()->json($targetUser);
        }

        // user hanya bisa lihat data sendiri
        if ($user->id != $id) {
            return response()->json([
                'status' => 'error',
                'message' => 'Akses ditolak: hanya bisa akses data sendiri'
            ], 403);
        }

        return response()->json($user);
    }

    // PUT /api/users/{id}
    // User dan Admin bisa update data diri sendiri (user) atau user lain (admin)
    public function update(Request $request, $id)
    {
        $user = $request->user();

        // Cek boleh akses update?
        if ($user->role !== 'admin' && $user->id != $id) {
            return response()->json([
                'status' => 'error',
                'message' => 'Akses ditolak: hanya bisa update data sendiri'
            ], 403);
        }

        $targetUser = User::find($id);
        if (!$targetUser) {
            return response()->json(['message' => 'User tidak ditemukan'], 404);
        }

        $validator = Validator::make($request->all(), [
            'first_name' => 'sometimes|required|string',
            'last_name' => 'sometimes|required|string',
            'gender' => 'sometimes|required|string',
            'username' => 'sometimes|required|string|unique:users,username,' . $id,
            'email' => 'sometimes|required|email|unique:users,email,' . $id,
            'phone' => 'sometimes|required|string',
            'password' => 'sometimes|nullable|string|min:6',
            'role' => 'sometimes|required|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => $validator->errors()->first()
            ], 422);
        }

        $data = $request->only(['first_name', 'last_name', 'gender', 'username', 'email', 'phone', 'role']);
        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $targetUser->update($data);

        return response()->json([
            'status' => 'success',
            'message' => 'User berhasil diperbarui',
            'user' => $targetUser
        ]);
    }

    // DELETE /api/users/{id}
    // User dan Admin bisa hapus data diri sendiri (user) atau user lain (admin)
    public function destroy(Request $request, $id)
    {
        $user = $request->user();

        if ($user->role !== 'admin' && $user->id != $id) {
            return response()->json([
                'status' => 'error',
                'message' => 'Akses ditolak: hanya bisa hapus data sendiri'
            ], 403);
        }

        $targetUser = User::find($id);
        if (!$targetUser) {
            return response()->json(['message' => 'User tidak ditemukan'], 404);
        }

        $targetUser->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'User berhasil dihapus'
        ]);
    }
}
