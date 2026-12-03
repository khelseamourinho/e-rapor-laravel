<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthController extends Controller
{
    /**
     * Arahkan halaman awal ke login untuk tamu atau halaman utama sesuai role.
     */
    public function index(): RedirectResponse
    {
        if (! Auth::check()) {
            return redirect()->route('login');
        }

        return $this->redirectBerdasarkanRole(Auth::user());
    }

    /**
     * Tampilkan halaman login.
     */
    public function showLogin(): View|RedirectResponse
    {
        if (Auth::check()) {
            return $this->redirectBerdasarkanRole(Auth::user());
        }

        return view('auth.login', ['title' => 'Login']);
    }

    /**
     * Proses login user memakai username dan password.
     */
    public function login(Request $request): RedirectResponse
    {
        $kredensial = $request->validate([
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        if (! Auth::attempt($kredensial, $request->boolean('remember'))) {
            return back()
                ->withErrors(['username' => 'Username atau password salah.'])
                ->onlyInput('username');
        }

        $user = Auth::user();

        // Tolak login jika akun guru atau siswa sedang nonaktif.
        if (! $this->apakahUserAktif($user)) {
            Auth::logout();

            return back()
                ->withErrors(['username' => 'Akun Anda sedang nonaktif. Hubungi admin.'])
                ->onlyInput('username');
        }

        $request->session()->regenerate();

        return $this->redirectBerdasarkanRole($user);
    }

    /**
     * Proses logout dan hapus sesi user.
     */
    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    /**
     * Cek apakah profil guru atau siswa milik user berstatus aktif.
     */
    private function apakahUserAktif(?User $user): bool
    {
        if (! $user) {
            return false;
        }

        if ($user->isGuru() && $user->guru && ! $user->guru->status) {
            return false;
        }

        if ($user->isSiswa() && $user->siswa && ! $user->siswa->status) {
            return false;
        }

        return true;
    }

    /**
     * Arahkan user ke halaman utama sesuai rolenya masing-masing.
     */
    private function redirectBerdasarkanRole(?User $user): RedirectResponse
    {
        if ($user?->isAdmin()) {
            return redirect()->intended(route('kelola_user.index'));
        }

        if ($user?->isGuru()) {
            return redirect()->intended(route('kelola_rapor.index'));
        }

        if ($user?->isSiswa()) {
            return redirect()->intended(route('daftar_rapor'));
        }

        abort(403, 'Role pengguna tidak valid.');
    }
}
