<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\LoginModels;
use Illuminate\Support\Facades\Session;

class LoginController extends Controller
{
    public function showForm()
    {
        return view('login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'password' => 'required',
            'role'     => 'required'
        ]);

        $user = LoginModels::findUser($request->username, $request->role);

        if ($user && password_verify($request->password, $user['password'])) {
            Session::put('username', $user['username']);
            Session::put('role', $user['role']);
            Session::put('user_id', $user['id']);

            return response()->json([
                'status' => 'success',
                'role' => $user['role']
            ]);
        }

        return response()->json([
            'status' => 'error',
            'message' => 'Login gagal! Username atau password salah atau role tidak cocok.'
        ]);
    }
}
