<?php

namespace App\Http\Controllers;

use App\Models\Client;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rule;

class AdminProfileController extends Controller
{
    public function edit()
    {
        $user = Auth::user();
        $clientId = session('active_client_id') ?? $user->client_id ?? null;
        $client = $clientId ? Client::find($clientId) : null;

        return view('admin.profil.edit', compact('user', 'client'));
    }

    public function update(Request $request)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        $clientId = session('active_client_id') ?? $user->client_id ?? null;
        $client = $clientId ? Client::find($clientId) : null;

        $validated = $request->validate([
            'name'          => ['required', 'string', 'max:100'],
            'email'         => ['required', 'email', 'max:150', Rule::unique('users', 'email')->ignore($user->id)],
            'no_hp'         => ['nullable', 'string', 'max:25'],
            'nama_client'   => ['nullable', 'string', 'max:150'],
            'alamat_client' => ['nullable', 'string', 'max:255'],
            'nama_bank'     => ['nullable', 'string', 'max:50'],
            'no_rekening'   => ['nullable', 'string', 'max:50'],
            'atas_nama'     => ['nullable', 'string', 'max:100'],
        ]);

        // 1. Update data akun admin pada tabel users
        $userData = [
            'name'  => $validated['name'],
            'email' => $validated['email'],
        ];

        if (Schema::hasColumn('users', 'no_hp')) {
            $userData['no_hp'] = $validated['no_hp'] ?? null;
        } elseif (Schema::hasColumn('users', 'telepon')) {
            $userData['telepon'] = $validated['no_hp'] ?? null;
        }

        $user->update($userData);

        // 2. Update data identitas & rekening client kost jika tersedia
        if ($client && Schema::hasTable('clients')) {
            $clientData = [];

            if (Schema::hasColumn('clients', 'nama_client') && !empty($validated['nama_client'])) {
                $clientData['nama_client'] = $validated['nama_client'];
            } elseif (Schema::hasColumn('clients', 'nama') && !empty($validated['nama_client'])) {
                $clientData['nama'] = $validated['nama_client'];
            }

            if (Schema::hasColumn('clients', 'no_hp')) {
                $clientData['no_hp'] = $validated['no_hp'] ?? null;
            } elseif (Schema::hasColumn('clients', 'telepon')) {
                $clientData['telepon'] = $validated['no_hp'] ?? null;
            }

            if (Schema::hasColumn('clients', 'alamat')) {
                $clientData['alamat'] = $validated['alamat_client'] ?? null;
            }

            if (Schema::hasColumn('clients', 'nama_bank')) {
                $clientData['nama_bank'] = $validated['nama_bank'] ?? null;
            }

            if (Schema::hasColumn('clients', 'no_rekening')) {
                $clientData['no_rekening'] = $validated['no_rekening'] ?? null;
            }

            if (Schema::hasColumn('clients', 'atas_nama')) {
                $clientData['atas_nama'] = $validated['atas_nama'] ?? null;
            }

            if (!empty($clientData)) {
                $client->update($clientData);
            }
        }

        return back()->with('success', 'Profil admin dan pengaturan kost berhasil diperbarui.');
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => ['required'],
            'password'         => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'current_password.required' => 'Password saat ini wajib diisi.',
            'password.min'              => 'Password baru minimal 8 karakter.',
            'password.confirmed'        => 'Konfirmasi password baru tidak cocok.',
        ]);

        /** @var \App\Models\User $user */
        $user = Auth::user();

        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors([
                'current_password' => 'Password saat ini yang Anda masukkan salah.',
            ]);
        }

        $user->update([
            'password' => Hash::make($request->password),
        ]);

        return back()->with('success', 'Password akun admin berhasil diubah.');
    }
}