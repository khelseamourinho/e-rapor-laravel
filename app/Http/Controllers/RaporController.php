<?php

namespace App\Http\Controllers;

use App\Models\Guru;
use App\Models\Rapor;
use App\Models\Siswa;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class RaporController extends Controller
{
    /**
     * Tampilkan daftar rapor khusus milik siswa yang sedang login.
     */
    public function daftarRapor(): View
    {
        /** @var User $user */
        $user = Auth::user();
        $siswa = $user->siswa;

        // Ambil hanya data rapor milik siswa yang login.
        $daftarRapor = $siswa
            ? Rapor::where('id_siswa', $siswa->id_siswa)->latest()->get()
            : collect();

        return view('daftar_rapor', [
            'title' => 'Daftar Rapor',
            'daftar_rapor' => $daftarRapor,
        ]);
    }

    /**
     * Tampilkan detail rapor dengan pengecekan hak akses siswa dan guru wali kelas.
     */
    public function show(Rapor $rapor): View
    {
        /** @var User $user */
        $user = Auth::user();

        // Siswa tidak boleh membuka detail rapor milik siswa lain.
        if ($user->isSiswa() && $rapor->id_siswa !== $user->siswa?->id_siswa) {
            abort(403, 'Anda tidak boleh melihat rapor siswa lain.');
        }

        // Guru hanya boleh membuka detail rapor siswa di kelas perwaliannya.
        if ($user->isGuru() && $rapor->wali_id !== $user->guru?->id_guru) {
            abort(403, 'Anda hanya dapat melihat rapor siswa di kelas perwalian Anda.');
        }

        return view('rapor', [
            'title' => 'Detail Rapor',
            'rapor' => $rapor,
        ]);
    }

    /**
     * Tampilkan halaman kelola rapor khusus guru wali kelas dengan pengelompokan bertingkat.
     */
    public function kelolaRapor(): View
    {
        /** @var User $user */
        $user = Auth::user();
        $guru = $user->guru;

        // Guru hanya melihat rapor di mana dirinya tercatat sebagai wali kelas.
        $daftarRapor = $guru
            ? Rapor::where('wali_id', $guru->id_guru)
                ->orderByDesc('tahun_ajaran')
                ->orderBy('kelas')
                ->orderBy('id_siswa')
                ->orderBy('semester')
                ->get()
            : collect();

        $raporPerTahun = $daftarRapor
            ->groupBy('tahun_ajaran')
            ->map(fn ($perTahun) => $perTahun
                ->groupBy('kelas')
                ->map(fn ($perKelas) => $perKelas->groupBy('id_siswa'))
            );

        // Siapkan daftar kelas dan siswa perwalian per tahun ajaran dari data rapor milik guru.
        $perwalianPerTahun = $raporPerTahun->map(
            fn ($perKelas) => $perKelas->map(
                fn ($perSiswa) => $perSiswa
                    ->map(fn ($raporSiswa) => $raporSiswa->first()?->siswa)
                    ->filter()
                    ->values()
            )
        );

        return view('kelola_rapor', [
            'title' => 'Kelola Rapor',
            'rapor_per_tahun' => $raporPerTahun,
            'perwalian_per_tahun' => $perwalianPerTahun,
        ]);
    }

    /**
     * Simpan data rapor baru oleh guru dengan wali kelas terkunci ke guru yang login.
     */
    public function store(Request $request): RedirectResponse
    {
        /** @var User $user */
        $user = Auth::user();
        $guru = $user->guru;

        if (! $guru) {
            abort(403, 'Profil guru tidak ditemukan.');
        }

        $data = $request->validate([
            'id_siswa' => ['required', 'exists:siswas,id_siswa'],
            'tahun_ajaran' => ['required', 'string', 'max:20'],
            'kelas' => ['required', 'string', 'max:20'],
            'semester' => ['required', 'in:Ganjil,Genap'],
            'nilai' => ['required', 'numeric', 'min:0', 'max:100'],
        ]);

        // Pastikan satu kelas pada tahun ajaran yang sama hanya diwalikan satu guru.
        $waliTercatat = Rapor::where('tahun_ajaran', $data['tahun_ajaran'])
            ->where('kelas', $data['kelas'])
            ->value('wali_id');

        if ($waliTercatat !== null && (int) $waliTercatat !== (int) $guru->id_guru) {
            return back()
                ->withErrors(['kelas' => 'Kelas ini pada tahun ajaran tersebut sudah diwalikan oleh guru lain.'])
                ->withInput();
        }

        // Pastikan siswa memang terdaftar di bawah perwalian guru pada tahun ajaran dan kelas ini.
        $adalahSiswaPerwalian = Rapor::where('wali_id', $guru->id_guru)
            ->where('tahun_ajaran', $data['tahun_ajaran'])
            ->where('kelas', $data['kelas'])
            ->where('id_siswa', $data['id_siswa'])
            ->exists();

        if (! $adalahSiswaPerwalian) {
            return back()
                ->withErrors(['id_siswa' => 'Anda hanya dapat menambah rapor untuk siswa perwalian Anda pada tahun ajaran dan kelas tersebut.'])
                ->withInput();
        }

        // Cegah duplikasi rapor untuk kombinasi siswa, tahun ajaran, kelas, dan semester.
        if ($this->raporSudahAda((int) $data['id_siswa'], $data['tahun_ajaran'], $data['kelas'], $data['semester'])) {
            return back()
                ->withErrors(['semester' => 'Rapor untuk siswa, tahun ajaran, kelas, dan semester ini sudah ada.'])
                ->withInput();
        }

        $data['wali_id'] = $guru->id_guru;
        $data['is_validated'] = false;
        $data['slug'] = $this->buatSlugRapor($data['kelas'], $data['semester'], $data['tahun_ajaran']);

        Rapor::create($data);

        return redirect()
            ->route('kelola_rapor.index')
            ->with('success', 'Data rapor berhasil ditambahkan.');
    }

    /**
     * Perbarui nilai rapor oleh guru wali kelas selama rapor belum divalidasi.
     */
    public function updateNilai(Request $request, Rapor $rapor): RedirectResponse
    {
        $this->pastikanWaliKelas($rapor);

        if ($rapor->is_validated) {
            abort(403, 'Rapor sudah divalidasi dan nilai tidak dapat diubah.');
        }

        $data = $request->validate([
            'nilai' => ['required', 'numeric', 'min:0', 'max:100'],
        ]);

        $rapor->update([
            'nilai' => $data['nilai'],
        ]);

        return redirect()
            ->route('kelola_rapor.index')
            ->with('success', 'Nilai rapor berhasil diperbarui.');
    }

    /**
     * Validasi rapor oleh guru wali kelas sehingga nilai terkunci permanen.
     */
    public function validasi(Rapor $rapor): RedirectResponse
    {
        $this->pastikanWaliKelas($rapor);

        $rapor->update([
            'is_validated' => true,
        ]);

        return redirect()
            ->route('kelola_rapor.index')
            ->with('success', 'Rapor berhasil divalidasi dan nilai dikunci.');
    }

    /**
     * Hapus data rapor oleh guru wali kelas selama rapor belum divalidasi.
     */
    public function destroy(Rapor $rapor): RedirectResponse
    {
        $this->pastikanWaliKelas($rapor);

        if ($rapor->is_validated) {
            abort(403, 'Rapor sudah divalidasi dan tidak dapat dihapus.');
        }

        $rapor->delete();

        return redirect()
            ->route('kelola_rapor.index')
            ->with('success', 'Data rapor berhasil dihapus.');
    }

    /**
     * Tampilkan halaman kelola penempatan rapor khusus admin.
     */
    public function kelolaPenempatan(): View
    {
        return view('kelola_penempatan', [
            'title' => 'Penempatan Rapor',
            'daftar_rapor' => Rapor::orderByDesc('tahun_ajaran')
                ->orderBy('kelas')
                ->orderBy('id_siswa')
                ->orderBy('semester')
                ->get(),
            'daftar_siswa' => Siswa::where('status', true)->get(),
            'daftar_guru' => Guru::where('status', true)->get(),
        ]);
    }

    /**
     * Simpan penempatan rapor baru oleh admin dan samakan wali kelas per tahun ajaran + kelas.
     */
    public function storePenempatan(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'id_siswa' => ['required', 'exists:siswas,id_siswa'],
            'wali_id' => ['required', 'exists:gurus,id_guru'],
            'tahun_ajaran' => ['required', 'string', 'max:20'],
            'kelas' => ['required', 'string', 'max:20'],
            'semester' => ['required', 'in:Ganjil,Genap'],
            'nilai' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'ganti_wali' => ['nullable', 'boolean'],
        ]);

        if ($this->raporSudahAda((int) $data['id_siswa'], $data['tahun_ajaran'], $data['kelas'], $data['semester'])) {
            return back()
                ->withErrors(['semester' => 'Penempatan rapor untuk siswa, tahun ajaran, kelas, dan semester ini sudah ada.'])
                ->withInput();
        }

        $gantiWali = $request->boolean('ganti_wali');

        DB::transaction(function () use ($data, $gantiWali): void {
            $waliTercatat = Rapor::where('tahun_ajaran', $data['tahun_ajaran'])
                ->where('kelas', $data['kelas'])
                ->value('wali_id');

            $waliDipakai = $data['wali_id'];

            if ($waliTercatat !== null) {
                if ($gantiWali) {
                    // Jika admin memilih mengganti wali kelas, sinkronkan seluruh rapor di kelas & tahun ajaran ini.
                    Rapor::where('tahun_ajaran', $data['tahun_ajaran'])
                        ->where('kelas', $data['kelas'])
                        ->update(['wali_id' => $data['wali_id']]);
                } else {
                    // Secara default samakan dengan wali kelas yang sudah tercatat pada semester pasangannya.
                    $waliDipakai = $waliTercatat;
                }
            }

            Rapor::create([
                'slug' => $this->buatSlugRapor($data['kelas'], $data['semester'], $data['tahun_ajaran']),
                'id_siswa' => $data['id_siswa'],
                'wali_id' => $waliDipakai,
                'tahun_ajaran' => $data['tahun_ajaran'],
                'kelas' => $data['kelas'],
                'semester' => $data['semester'],
                'nilai' => $data['nilai'] ?? 0,
                'is_validated' => false,
            ]);
        });

        return redirect()
            ->route('kelola_penempatan.index')
            ->with('success', 'Penempatan rapor berhasil ditambahkan.');
    }

    /**
     * Perbarui detail penempatan rapor oleh admin dan sinkronkan wali kelas pada kelas & tahun ajaran yang sama.
     */
    public function updatePenempatan(Request $request, Rapor $rapor): RedirectResponse
    {
        $data = $request->validate([
            'id_siswa' => ['required', 'exists:siswas,id_siswa'],
            'wali_id' => ['required', 'exists:gurus,id_guru'],
            'tahun_ajaran' => ['required', 'string', 'max:20'],
            'kelas' => ['required', 'string', 'max:20'],
            'semester' => ['required', 'in:Ganjil,Genap'],
        ]);

        if ($this->raporSudahAda((int) $data['id_siswa'], $data['tahun_ajaran'], $data['kelas'], $data['semester'], $rapor->id)) {
            return back()
                ->withErrors(['semester' => 'Kombinasi siswa, tahun ajaran, kelas, dan semester sudah digunakan rapor lain.'])
                ->withInput();
        }

        DB::transaction(function () use ($rapor, $data): void {
            $rapor->update($data);

            // Sinkronkan wali kelas pada seluruh rapor dengan tahun ajaran dan kelas yang sama (Ganjil & Genap).
            Rapor::where('tahun_ajaran', $data['tahun_ajaran'])
                ->where('kelas', $data['kelas'])
                ->update(['wali_id' => $data['wali_id']]);
        });

        return redirect()
            ->route('kelola_penempatan.index')
            ->with('success', 'Penempatan rapor dan wali kelas berhasil diperbarui.');
    }

    /**
     * Pastikan guru yang login adalah wali kelas dari rapor yang diakses.
     */
    private function pastikanWaliKelas(Rapor $rapor): void
    {
        /** @var User $user */
        $user = Auth::user();
        $guru = $user->guru;

        if (! $guru || (int) $rapor->wali_id !== (int) $guru->id_guru) {
            abort(403, 'Anda bukan wali kelas untuk rapor ini.');
        }
    }

    /**
     * Cek apakah kombinasi siswa, tahun ajaran, kelas, dan semester sudah ada.
     */
    private function raporSudahAda(int $idSiswa, string $tahunAjaran, string $kelas, string $semester, ?int $kecualiId = null): bool
    {
        return Rapor::where('id_siswa', $idSiswa)
            ->where('tahun_ajaran', $tahunAjaran)
            ->where('kelas', $kelas)
            ->where('semester', $semester)
            ->when($kecualiId !== null, fn ($query) => $query->where('id', '!=', $kecualiId))
            ->exists();
    }

    /**
     * Buat slug unik untuk URL detail rapor.
     */
    private function buatSlugRapor(string $kelas, string $semester, string $tahunAjaran): string
    {
        return Str::slug("rapor-kelas-{$kelas}-{$semester}-{$tahunAjaran}-".Str::lower(Str::random(5)));
    }
}
