<?php

namespace Tests\Feature;

use App\Models\Guru;
use App\Models\Rapor;
use App\Models\Siswa;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthAndRoleAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login_on_protected_pages(): void
    {
        $this->get('/daftar_rapor')->assertRedirect('/login');
        $this->get('/kelola_rapor')->assertRedirect('/login');
        $this->get('/kelola_user')->assertRedirect('/login');
        $this->get('/kelola_penempatan')->assertRedirect('/login');
    }

    public function test_users_can_login_and_redirect_by_role(): void
    {
        $admin = User::factory()->admin()->create([
            'username' => 'admin1',
            'password' => 'secret123',
        ]);
        $guru = Guru::factory()->create();
        $siswa = Siswa::factory()->create();

        $this->post('/login', [
            'username' => $admin->username,
            'password' => 'secret123',
        ])->assertRedirect('/kelola_user');
        $this->assertAuthenticatedAs($admin);
        $this->post('/logout')->assertRedirect('/login');

        $this->post('/login', [
            'username' => $guru->user->username,
            'password' => 'password',
        ])->assertRedirect('/kelola_rapor');
        $this->assertAuthenticatedAs($guru->user);
        $this->post('/logout')->assertRedirect('/login');

        $this->post('/login', [
            'username' => $siswa->user->username,
            'password' => 'password',
        ])->assertRedirect('/daftar_rapor');
        $this->assertAuthenticatedAs($siswa->user);
    }

    public function test_inactive_siswa_or_guru_cannot_login(): void
    {
        $siswaNonaktif = Siswa::factory()->create(['status' => false]);

        $this->post('/login', [
            'username' => $siswaNonaktif->user->username,
            'password' => 'password',
        ])->assertSessionHasErrors('username');

        $this->assertGuest();
    }

    public function test_role_access_restrictions_are_enforced(): void
    {
        $admin = User::factory()->admin()->create();
        $guru = Guru::factory()->create();
        $siswa = Siswa::factory()->create();

        // Siswa hanya boleh buka daftar_rapor, ditolak di halaman guru & admin.
        $this->actingAs($siswa->user)->get('/daftar_rapor')->assertOk();
        $this->actingAs($siswa->user)->get('/kelola_rapor')->assertForbidden();
        $this->actingAs($siswa->user)->get('/kelola_user')->assertForbidden();
        $this->actingAs($siswa->user)->get('/kelola_penempatan')->assertForbidden();

        // Guru hanya boleh buka kelola_rapor, ditolak di halaman siswa & admin.
        $this->actingAs($guru->user)->get('/kelola_rapor')->assertOk();
        $this->actingAs($guru->user)->get('/daftar_rapor')->assertForbidden();
        $this->actingAs($guru->user)->get('/kelola_user')->assertForbidden();
        $this->actingAs($guru->user)->get('/kelola_penempatan')->assertForbidden();

        // Admin hanya boleh buka kelola_user & kelola_penempatan, ditolak di daftar_rapor & kelola_rapor.
        $this->actingAs($admin)->get('/kelola_user')->assertOk();
        $this->actingAs($admin)->get('/kelola_penempatan')->assertOk();
        $this->actingAs($admin)->get('/daftar_rapor')->assertForbidden();
        $this->actingAs($admin)->get('/kelola_rapor')->assertForbidden();
    }

    public function test_siswa_only_sees_own_rapor_and_cannot_open_other_siswa_rapor(): void
    {
        $siswaA = Siswa::factory()->create();
        $siswaB = Siswa::factory()->create();
        $guru = Guru::factory()->create();

        $raporA = Rapor::factory()->create([
            'id_siswa' => $siswaA->id_siswa,
            'wali_id' => $guru->id_guru,
            'tahun_ajaran' => '2030/2031',
        ]);

        $raporB = Rapor::factory()->create([
            'id_siswa' => $siswaB->id_siswa,
            'wali_id' => $guru->id_guru,
            'tahun_ajaran' => '2035/2036',
        ]);

        // Siswa A hanya melihat rapor A pada daftar_rapor.
        $this->actingAs($siswaA->user)
            ->get('/daftar_rapor')
            ->assertOk()
            ->assertSee('2030/2031')
            ->assertDontSee('2035/2036');

        // Siswa A boleh buka detail rapor A, tapi ditolak di detail rapor B.
        $this->actingAs($siswaA->user)->get('/rapor/'.$raporA->slug)->assertOk();
        $this->actingAs($siswaA->user)->get('/rapor/'.$raporB->slug)->assertForbidden();
    }

    public function test_guru_can_create_new_tahun_ajaran_and_delete_rapor(): void
    {
        $guru = Guru::factory()->create();
        $guruLain = Guru::factory()->create();
        $siswa = Siswa::factory()->create();

        // Guru bisa membuat tahun ajaran baru dan memilih siswa untuk kelasnya.
        // Meski wali_id dikirim berbeda, backend tetap mengunci wali_id ke guru yang login.
        $this->actingAs($guru->user)
            ->get('/kelola_rapor/tambah?mode=baru')
            ->assertOk()
            ->assertSee($siswa->user->name);

        $this->actingAs($guru->user)
            ->post('/kelola_rapor', [
                'id_siswa' => $siswa->id_siswa,
                'wali_id' => $guruLain->id_guru,
                'tahun_ajaran' => '2027/2028',
                'kelas' => '6',
                'semester' => 'Ganjil',
                'nilai' => Rapor::nilaiDefault(92),
            ])
            ->assertRedirect('/kelola_rapor');

        $rapor = Rapor::where('id_siswa', $siswa->id_siswa)
            ->where('tahun_ajaran', '2027/2028')
            ->where('kelas', '6')
            ->where('semester', 'Ganjil')
            ->firstOrFail();

        $this->assertSame($siswa->id_siswa, $rapor->id_siswa);
        $this->assertSame($guru->id_guru, $rapor->wali_id);
        $this->assertFalse($rapor->is_validated);

        $this->actingAs($guru->user)
            ->delete('/kelola_rapor/'.$rapor->id)
            ->assertRedirect('/kelola_rapor');

        $this->assertDatabaseMissing('rapor', ['id' => $rapor->id]);
    }

    public function test_guru_only_sees_and_opens_own_wali_kelas_rapor(): void
    {
        $guruA = Guru::factory()->create();
        $guruB = Guru::factory()->create();
        $siswaA = Siswa::factory()->create();
        $siswaB = Siswa::factory()->create();

        $raporA = Rapor::factory()->create([
            'id_siswa' => $siswaA->id_siswa,
            'wali_id' => $guruA->id_guru,
            'tahun_ajaran' => '2026/2027',
            'kelas' => '4',
            'semester' => 'Ganjil',
        ]);

        $raporB = Rapor::factory()->create([
            'id_siswa' => $siswaB->id_siswa,
            'wali_id' => $guruB->id_guru,
            'tahun_ajaran' => '2028/2029',
            'kelas' => '5',
            'semester' => 'Genap',
        ]);

        $this->actingAs($guruA->user)
            ->get('/kelola_rapor')
            ->assertOk()
            ->assertSee('+ Tambah Tahun Ajaran Baru')
            ->assertSee('+ Tambah Rapor')
            ->assertSee($siswaA->user->name)
            ->assertSee($raporA->slug)
            ->assertSee('2026/2027')
            ->assertSee('Kelas 4')
            ->assertDontSee($raporB->slug)
            ->assertDontSee('2028/2029')
            ->assertDontSee('Kelas 5');

        $this->actingAs($guruA->user)->get('/rapor/'.$raporA->slug)->assertOk();
        $this->actingAs($guruA->user)->get('/rapor/'.$raporB->slug)->assertForbidden();
    }

    public function test_guru_cannot_create_rapor_for_class_or_student_registered_with_other_wali_in_same_year(): void
    {
        $guruA = Guru::factory()->create();
        $guruB = Guru::factory()->create();
        $siswa1 = Siswa::factory()->create();
        $siswa2 = Siswa::factory()->create();

        Rapor::factory()->create([
            'id_siswa' => $siswa1->id_siswa,
            'wali_id' => $guruA->id_guru,
            'tahun_ajaran' => '2026/2027',
            'kelas' => '4',
            'semester' => 'Ganjil',
        ]);

        // Siswa2 sudah berada di kelas Guru B pada tahun ajaran 2026/2027.
        Rapor::factory()->create([
            'id_siswa' => $siswa2->id_siswa,
            'wali_id' => $guruB->id_guru,
            'tahun_ajaran' => '2026/2027',
            'kelas' => '5',
            'semester' => 'Ganjil',
        ]);

        // Guru B tidak boleh menambah rapor pada tahun ajaran & kelas yang sudah diwalikan Guru A.
        $this->actingAs($guruB->user)
            ->post('/kelola_rapor', [
                'id_siswa' => $siswa2->id_siswa,
                'tahun_ajaran' => '2026/2027',
                'kelas' => '4',
                'semester' => 'Genap',
                'nilai' => Rapor::nilaiDefault(85),
            ])
            ->assertSessionHasErrors('kelas');

        // Guru A tidak boleh mengambil siswa2 yang sudah masuk kelas Guru B pada tahun ajaran yang sama.
        $this->actingAs($guruA->user)
            ->post('/kelola_rapor', [
                'id_siswa' => $siswa2->id_siswa,
                'tahun_ajaran' => '2026/2027',
                'kelas' => '4',
                'semester' => 'Genap',
                'nilai' => Rapor::nilaiDefault(85),
            ])
            ->assertSessionHasErrors('id_siswa');

        // Pada tahun ajaran baru (2027/2028), Guru A boleh memilih siswa2 untuk masuk ke kelasnya.
        $this->actingAs($guruA->user)
            ->post('/kelola_rapor', [
                'id_siswa' => $siswa2->id_siswa,
                'tahun_ajaran' => '2027/2028',
                'kelas' => '4',
                'semester' => 'Ganjil',
                'nilai' => Rapor::nilaiDefault(88),
            ])
            ->assertRedirect('/kelola_rapor');

        // Guru A boleh menambah semester Genap untuk siswa1 di tahun ajaran 2026/2027.
        $this->actingAs($guruA->user)
            ->post('/kelola_rapor', [
                'id_siswa' => $siswa1->id_siswa,
                'tahun_ajaran' => '2026/2027',
                'kelas' => '4',
                'semester' => 'Genap',
                'nilai' => Rapor::nilaiDefault(90),
            ])
            ->assertRedirect('/kelola_rapor');

        // Duplikasi siswa + tahun ajaran + kelas + semester yang sama harus ditolak.
        $this->actingAs($guruA->user)
            ->post('/kelola_rapor', [
                'id_siswa' => $siswa1->id_siswa,
                'tahun_ajaran' => '2026/2027',
                'kelas' => '4',
                'semester' => 'Genap',
                'nilai' => Rapor::nilaiDefault(91),
            ])
            ->assertSessionHasErrors('semester');
    }

    public function test_guru_can_update_nilai_and_validate_locks_further_changes(): void
    {
        $guruA = Guru::factory()->create();
        $guruB = Guru::factory()->create();
        $rapor = Rapor::factory()->create([
            'wali_id' => $guruA->id_guru,
            'nilai' => Rapor::nilaiDefault(80),
            'is_validated' => false,
        ]);

        // Guru lain tidak boleh membuka edit nilai, mengubah nilai, memvalidasi, atau menghapus rapor milik Guru A.
        $this->actingAs($guruB->user)
            ->get('/kelola_rapor/'.$rapor->id.'/nilai/edit')
            ->assertForbidden();
        $this->actingAs($guruB->user)
            ->put('/kelola_rapor/'.$rapor->id.'/nilai', ['nilai' => Rapor::nilaiDefault(95)])
            ->assertForbidden();
        $this->actingAs($guruB->user)
            ->post('/kelola_rapor/'.$rapor->id.'/validasi')
            ->assertForbidden();
        $this->actingAs($guruB->user)
            ->delete('/kelola_rapor/'.$rapor->id)
            ->assertForbidden();

        // Guru A bisa membuka halaman edit nilai dan memperbarui nilai sebelum divalidasi.
        $this->actingAs($guruA->user)
            ->get('/kelola_rapor/'.$rapor->id.'/nilai/edit')
            ->assertOk()
            ->assertSeeInOrder(array_values(Rapor::DAFTAR_MAPEL));

        // Kirim urutan key terbalik untuk memastikan urutan tersimpan tetap mengikuti DAFTAR_MAPEL.
        $nilaiBaru = [
            'pjok' => 91,
            'seni_budaya' => 89,
            'bahasa_inggris' => 87,
            'ips' => 86,
            'ipa' => 85,
            'matematika' => 90,
            'bahasa_indonesia' => 88,
            'ppkn' => 84,
            'agama' => 92,
        ];

        $this->actingAs($guruA->user)
            ->put('/kelola_rapor/'.$rapor->id.'/nilai', ['nilai' => $nilaiBaru])
            ->assertRedirect('/kelola_rapor');

        $raporTerbaru = $rapor->fresh();
        $this->assertSame(array_keys(Rapor::DAFTAR_MAPEL), array_keys($raporTerbaru->nilai));
        $this->assertSame(92.0, (float) $raporTerbaru->nilai['agama']);
        $this->assertSame(91.0, (float) $raporTerbaru->nilai['pjok']);

        // Guru A memvalidasi rapor -> is_validated menjadi true.
        $this->actingAs($guruA->user)
            ->post('/kelola_rapor/'.$rapor->id.'/validasi')
            ->assertRedirect('/kelola_rapor');

        $this->assertTrue($rapor->fresh()->is_validated);

        // Setelah tervalidasi, tampilan menunjukkan Tervalidasi dan edit/hapus ditolak 403.
        $this->actingAs($guruA->user)
            ->get('/kelola_rapor')
            ->assertOk()
            ->assertSee('Tervalidasi');

        $this->actingAs($guruA->user)
            ->get('/kelola_rapor/'.$rapor->id.'/nilai/edit')
            ->assertForbidden();
        $this->actingAs($guruA->user)
            ->put('/kelola_rapor/'.$rapor->id.'/nilai', ['nilai' => Rapor::nilaiDefault(99)])
            ->assertForbidden();
        $this->actingAs($guruA->user)
            ->delete('/kelola_rapor/'.$rapor->id)
            ->assertForbidden();
    }

    public function test_admin_can_manage_penempatan_and_sync_wali_kelas_across_semesters(): void
    {
        $admin = User::factory()->admin()->create();
        $guruA = Guru::factory()->create();
        $guruB = Guru::factory()->create();
        $siswa = Siswa::factory()->create();

        // Admin membuat penempatan semester Ganjil dengan Guru A.
        $this->actingAs($admin)
            ->post('/kelola_penempatan', [
                'id_siswa' => $siswa->id_siswa,
                'wali_id' => $guruA->id_guru,
                'tahun_ajaran' => '2026/2027',
                'kelas' => '4',
                'semester' => 'Ganjil',
            ])
            ->assertRedirect('/kelola_penempatan');

        // Admin menambah semester Genap tanpa centang ganti_wali -> wali otomatis disamakan ke Guru A.
        $this->actingAs($admin)
            ->post('/kelola_penempatan', [
                'id_siswa' => $siswa->id_siswa,
                'wali_id' => $guruB->id_guru,
                'tahun_ajaran' => '2026/2027',
                'kelas' => '4',
                'semester' => 'Genap',
            ])
            ->assertRedirect('/kelola_penempatan');

        $raporGanjil = Rapor::where('tahun_ajaran', '2026/2027')
            ->where('kelas', '4')
            ->where('semester', 'Ganjil')
            ->firstOrFail();
        $raporGenap = Rapor::where('tahun_ajaran', '2026/2027')
            ->where('kelas', '4')
            ->where('semester', 'Genap')
            ->firstOrFail();

        $this->assertSame($guruA->id_guru, $raporGanjil->wali_id);
        $this->assertSame($guruA->id_guru, $raporGenap->wali_id);

        // Admin mengubah wali_id pada salah satu rapor ke Guru B -> Ganjil dan Genap ikut tersinkron ke Guru B.
        $this->actingAs($admin)
            ->put('/kelola_penempatan/'.$raporGanjil->id, [
                'id_siswa' => $siswa->id_siswa,
                'wali_id' => $guruB->id_guru,
                'tahun_ajaran' => '2026/2027',
                'kelas' => '4',
                'semester' => 'Ganjil',
            ])
            ->assertRedirect('/kelola_penempatan');

        $this->assertSame($guruB->id_guru, $raporGanjil->fresh()->wali_id);
        $this->assertSame($guruB->id_guru, $raporGenap->fresh()->wali_id);

        // Halaman kelola_penempatan mendukung filter tahun ajaran & kelas.
        $this->actingAs($admin)
            ->get('/kelola_penempatan?tahun_ajaran=2026%2F2027&kelas=4')
            ->assertOk()
            ->assertSee($siswa->user->name)
            ->assertSee('Kelas 4 - Ganjil');
    }

    public function test_admin_can_create_update_and_delete_users(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->post('/kelola_user', [
                'username' => '0089998881',
                'name' => 'Siswa Baru',
                'role' => 'siswa',
                'password' => 'rahasia123',
                'status' => '1',
            ])
            ->assertRedirect('/kelola_user');

        $userSiswa = User::where('username', '0089998881')->firstOrFail();
        $this->assertDatabaseHas('siswas', [
            'user_id' => $userSiswa->id,
            'nisn' => '0089998881',
            'status' => true,
        ]);

        $this->actingAs($admin)
            ->put('/kelola_user/'.$userSiswa->id, [
                'username' => '0089998882',
                'name' => 'Siswa Diubah',
                'status' => '0',
            ])
            ->assertRedirect('/kelola_user');

        $this->assertDatabaseHas('users', [
            'id' => $userSiswa->id,
            'username' => '0089998882',
            'name' => 'Siswa Diubah',
        ]);

        // Admin tidak boleh menghapus dirinya sendiri.
        $this->actingAs($admin)
            ->delete('/kelola_user/'.$admin->id)
            ->assertRedirect('/kelola_user');
        $this->assertDatabaseHas('users', ['id' => $admin->id]);

        // Admin boleh menghapus user lain.
        $this->actingAs($admin)
            ->delete('/kelola_user/'.$userSiswa->id)
            ->assertRedirect('/kelola_user');
        $this->assertDatabaseMissing('users', ['id' => $userSiswa->id]);
    }
}
