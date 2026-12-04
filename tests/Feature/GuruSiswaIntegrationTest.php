<?php

namespace Tests\Feature;

use App\Models\Guru;
use App\Models\Rapor;
use App\Models\Siswa;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Tests\TestCase;

class GuruSiswaIntegrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_guru_and_siswa_factories_integrate_with_user(): void
    {
        $guru = Guru::factory()->create();
        $siswa = Siswa::factory()->create();

        $this->assertInstanceOf(User::class, $guru->user);
        $this->assertTrue($guru->user->isGuru());
        $this->assertSame($guru->nip, $guru->user->username);
        $this->assertSame($guru->id_guru, $guru->user->guru->id_guru);

        $this->assertInstanceOf(User::class, $siswa->user);
        $this->assertTrue($siswa->user->isSiswa());
        $this->assertSame($siswa->nisn, $siswa->user->username);
        $this->assertSame($siswa->id_siswa, $siswa->user->siswa->id_siswa);
        $this->assertStringStartsWith('008', $siswa->nisn);
    }

    public function test_database_seeder_and_auth_readiness(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->assertDatabaseCount('users', 39);
        $this->assertDatabaseCount('gurus', 7);
        $this->assertDatabaseCount('siswas', 31);
        $this->assertDatabaseCount('rapor', 180);

        $this->assertTrue(Auth::attempt(['username' => 'admin', 'password' => 'password']));
        $this->assertTrue(Auth::user()->isAdmin());
        Auth::logout();

        $this->assertTrue(Auth::attempt(['username' => '198504122010011005', 'password' => 'password']));
        $this->assertTrue(Auth::user()->isGuru());
        $this->assertNotNull(Auth::user()->guru);
        Auth::logout();

        $this->assertTrue(Auth::attempt(['username' => '0081234501', 'password' => 'password']));
        $this->assertTrue(Auth::user()->isSiswa());
        $this->assertNotNull(Auth::user()->siswa);
    }

    public function test_seeded_rapor_has_consistent_wali_per_kelas_and_student_history(): void
    {
        $this->seed(DatabaseSeeder::class);

        // Siswa pertama adalah angkatan Kelas 6 dengan riwayat lengkap Kelas 1 s.d. 6.
        $siswaKelas6 = Siswa::where('nisn', '0081234501')->firstOrFail();
        $raporSiswa6 = Rapor::where('id_siswa', $siswaKelas6->id_siswa)->get();
        $this->assertCount(11, $raporSiswa6);
        $this->assertSame(6, $raporSiswa6->pluck('wali_id')->unique()->count());
        $this->assertTrue($raporSiswa6->where('tahun_ajaran', '2025/2026')->every(fn (Rapor $rapor): bool => $rapor->is_validated));
        $this->assertTrue($raporSiswa6->where('tahun_ajaran', '2026/2027')->every(fn (Rapor $rapor): bool => ! $rapor->is_validated && $rapor->semester === 'Ganjil'));

        // Siswa kelompok terakhir adalah Kelas 1 dengan 1 rapor tahun ajaran aktif.
        $siswaKelas1 = Siswa::where('nisn', '0081234526')->firstOrFail();
        $raporSiswa1 = Rapor::where('id_siswa', $siswaKelas1->id_siswa)->get();
        $this->assertCount(1, $raporSiswa1);
        $this->assertSame('2026/2027', $raporSiswa1->first()->tahun_ajaran);
        $this->assertSame('1', $raporSiswa1->first()->kelas);

        // Pada tahun ajaran aktif, setiap kelas (1..6) punya 5 siswa dan wali kelas yang berbeda.
        $raporAktif = Rapor::where('tahun_ajaran', '2026/2027')->get();
        $this->assertCount(30, $raporAktif);
        $this->assertSame(6, $raporAktif->pluck('wali_id')->unique()->count());

        for ($kelas = 1; $kelas <= 6; $kelas++) {
            $perKelas = $raporAktif->where('kelas', (string) $kelas);
            $this->assertCount(5, $perKelas);
            $this->assertSame(1, $perKelas->pluck('wali_id')->unique()->count());
        }
    }

    public function test_rapor_pages_render_with_wali_and_siswa_names(): void
    {
        $this->seed(DatabaseSeeder::class);
        $rapor = Rapor::firstOrFail();

        $this->actingAs($rapor->siswa->user)
            ->get('/daftar_rapor')
            ->assertStatus(200)
            ->assertSee($rapor->wali->user->name)
            ->assertSee($rapor->siswa->user->name)
            ->assertSee('Semester '.$rapor->semester)
            ->assertDontSee('Semester '.$rapor->semester.' |');

        $this->actingAs($rapor->siswa->user)
            ->get('/rapor/'.$rapor->slug)
            ->assertStatus(200)
            ->assertSee($rapor->wali->user->name)
            ->assertSee($rapor->siswa->user->name)
            ->assertSeeInOrder(array_values(Rapor::DAFTAR_MAPEL));
    }

    public function test_seeded_rapor_nilai_are_varied_and_within_valid_range(): void
    {
        $this->seed(DatabaseSeeder::class);

        $semuaRapor = Rapor::all();
        $this->assertCount(180, $semuaRapor);

        foreach ($semuaRapor as $rapor) {
            $this->assertSame(array_keys(Rapor::DAFTAR_MAPEL), array_keys($rapor->nilai));

            $skorUnik = [];
            foreach ($rapor->nilai as $nilaiMapel) {
                $this->assertGreaterThanOrEqual(60, $nilaiMapel);
                $this->assertLessThanOrEqual(100, $nilaiMapel);
                $skorUnik[(string) $nilaiMapel] = true;
            }

            $this->assertGreaterThanOrEqual(3, count($skorUnik));
        }

        $rataRataAktif = Rapor::where('tahun_ajaran', '2026/2027')
            ->get()
            ->map(fn (Rapor $rapor): float => $rapor->rataRataNilai());

        $this->assertLessThan(78.0, $rataRataAktif->min());
        $this->assertGreaterThan(86.0, $rataRataAktif->max());
        $this->assertGreaterThanOrEqual(10, $rataRataAktif->map(fn (float $avg): string => (string) $avg)->unique()->count());
    }
}
