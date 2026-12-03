<?php

namespace App\Http\Controllers;

use App\Models\Guru;
use App\Models\Siswa;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class UserController extends Controller
{
    /**
     * Tampilkan daftar semua user untuk halaman kelola user admin.
     */
    public function index(): View
    {
        $daftarUser = User::with(['guru', 'siswa'])
            ->latest()
            ->get();

        return view('kelola_user', [
            'title' => 'Kelola User',
            'daftar_user' => $daftarUser,
        ]);
    }

    /**
     * Simpan user baru beserta profil guru atau siswa sesuai role.
     */
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'username' => ['required', 'string', 'max:50', 'unique:users,username'],
            'name' => ['required', 'string', 'max:255'],
            'role' => ['required', Rule::in(['admin', 'guru', 'siswa'])],
            'password' => ['required', 'string', 'min:6'],
            'status' => ['nullable', 'boolean'],
        ]);

        // Cek agar username tidak bentrok dengan NIP guru atau NISN siswa.
        if ($data['role'] === 'guru') {
            $request->validate([
                'username' => ['unique:gurus,nip'],
            ]);
        }

        if ($data['role'] === 'siswa') {
            $request->validate([
                'username' => ['unique:siswas,nisn'],
            ]);
        }

        $statusAktif = $request->boolean('status', true);

        DB::transaction(function () use ($data, $statusAktif): void {
            $user = User::create([
                'username' => $data['username'],
                'name' => $data['name'],
                'role' => $data['role'],
                'password' => $data['password'],
            ]);

            // Buat data relasi guru atau siswa memakai username sebagai NIP/NISN.
            if ($data['role'] === 'guru') {
                Guru::create([
                    'user_id' => $user->id,
                    'nip' => $data['username'],
                    'status' => $statusAktif,
                ]);
            }

            if ($data['role'] === 'siswa') {
                Siswa::create([
                    'user_id' => $user->id,
                    'nisn' => $data['username'],
                    'status' => $statusAktif,
                ]);
            }
        });

        return redirect()
            ->route('kelola_user.index')
            ->with('success', 'User berhasil ditambahkan.');
    }

    /**
     * Perbarui data user dan status aktif profilnya.
     */
    public function update(Request $request, User $user): RedirectResponse
    {
        $data = $request->validate([
            'username' => ['required', 'string', 'max:50', Rule::unique('users', 'username')->ignore($user->id)],
            'name' => ['required', 'string', 'max:255'],
            'password' => ['nullable', 'string', 'min:6'],
            'status' => ['nullable', 'boolean'],
        ]);

        if ($user->guru) {
            $request->validate([
                'username' => [Rule::unique('gurus', 'nip')->ignore($user->guru->id_guru, 'id_guru')],
            ]);
        }

        if ($user->siswa) {
            $request->validate([
                'username' => [Rule::unique('siswas', 'nisn')->ignore($user->siswa->id_siswa, 'id_siswa')],
            ]);
        }

        $statusAktif = $request->boolean('status');

        DB::transaction(function () use ($user, $data, $statusAktif): void {
            $payload = [
                'username' => $data['username'],
                'name' => $data['name'],
            ];

            if (! empty($data['password'])) {
                $payload['password'] = $data['password'];
            }

            $user->update($payload);

            if ($user->guru) {
                $user->guru->update([
                    'nip' => $data['username'],
                    'status' => $statusAktif,
                ]);
            }

            if ($user->siswa) {
                $user->siswa->update([
                    'nisn' => $data['username'],
                    'status' => $statusAktif,
                ]);
            }
        });

        return redirect()
            ->route('kelola_user.index')
            ->with('success', 'Data user berhasil diperbarui.');
    }

    /**
     * Hapus user (admin tidak bisa menghapus akun yang sedang dipakai login).
     */
    public function destroy(User $user): RedirectResponse
    {
        if ($user->id === Auth::id()) {
            return redirect()
                ->route('kelola_user.index')
                ->with('error', 'Anda tidak dapat menghapus akun yang sedang dipakai login.');
        }

        $user->delete();

        return redirect()
            ->route('kelola_user.index')
            ->with('success', 'User berhasil dihapus.');
    }
}
