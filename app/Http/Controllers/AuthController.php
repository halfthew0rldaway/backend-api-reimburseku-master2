<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        // 1. Validasi input
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        // 2. Cari user berdasarkan email
        $user = Employee::where('email', $request->email)->first();

        // 3. Cek apakah user ada dan password cocok
        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json([
                'message' => 'Email atau Password salah'
            ], 401);
        }

        // 4. Generate Token dari Sanctum!
        $token = $user->createToken('token_reimburseku')->plainTextToken;

        // 5. Kembalikan response berisi token
        return response()->json([
            'message' => 'Login berhasil',
            'user'=>$user,
            'token' => $token,
        ]);
    }
    
}
