<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\ClientUser;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class AuthApiController extends Controller
{
    // REGISTER ADMIN BARU
    public function registerAdmin(Request $request)
    {
        // Memastikan pengguna yang membuat admin adalah admin tenant
        $admin = $request->user()
            ->clientUsers()
            ->where('role', 'admin_client')
            ->where('is_active', 1)
            ->first();

        if (!$admin) {
            return response()->json([
                'message' => 'Hanya admin tenant yang dapat membuat admin baru.'
            ], 403);
        }

        $validated = $request->validate([
            'nama' => 'required|string|max:100',
            'email' => 'required|email|unique:users,email',
            'no_hp' => 'nullable|string|max:20',
            'password' => 'required|string|min:6|confirmed',
        ]);

        $result = DB::transaction(function () use ($validated, $admin) {

            $user = User::create([
                'nama' => $validated['nama'],
                'email' => $validated['email'],
                'no_hp' => $validated['no_hp'] ?? null,
                'password_hash' => Hash::make($validated['password']),
                'status' => 'aktif',
            ]);

            $clientUser = ClientUser::create([
                'user_id' => $user->id,
                'client_id' => $admin->client_id,
                'role' => 'admin_client',
                'is_active' => 1,
            ]);

            return compact('user', 'clientUser');
        });

        return response()->json([
            'message' => 'Admin baru berhasil dibuat.',
            'data' => [
                'id' => $result['user']->id,
                'nama' => $result['user']->nama,
                'email' => $result['user']->email,
                'role' => $result['clientUser']->role,
                'client_id' => $result['clientUser']->client_id,
            ]
        ], 201);
    }

    public function login(Request $request)
    {
        $validated = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        $user = User::where('email', $validated['email'])->first();

        if (!$user || !Hash::check($validated['password'], $user->password_hash)) {
            return response()->json([
                'message' => 'Email atau password salah.'
            ], 401);
        }

        // Memastikan user memiliki role admin_client yang aktif
        $clientUser = $user->clientUsers()
            ->where('role', 'admin_client')
            ->where('is_active', 1)
            ->first();

        if (!$clientUser) {
            return response()->json([
                'message' => 'Akses hanya untuk admin tenant.'
            ], 403);
        }

        $token = $user->createToken('api_token')->plainTextToken;

        return response()->json([
            'message' => 'Login berhasil.',
            'data' => [
                'token' => $token,
                'user' => [
                    'id' => $user->id,
                    'nama' => $user->nama,
                    'email' => $user->email,
                    'role' => $clientUser->role,
                    'client_id' => $clientUser->client_id,
                ]
            ]
        ], 200);
    }

    // LOGOUT
    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'message' => 'Logout berhasil.'
        ], 200);
    }
}
