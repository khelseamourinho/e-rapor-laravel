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

        $this->assertDatabaseCount('users', 11);
        $this->assertDatabaseCount('gurus', 5);
        $this->assertDatabaseCount('siswas', 5);
        $this->assertDatabaseCount('rapor', 12);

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

    public function test_rapor_pages_render_with_wali_and_siswa_names(): void
    {
        $this->seed(DatabaseSeeder::class);
        $rapor = Rapor::firstOrFail();

        $this->get('/daftar_rapor')
            ->assertStatus(200)
            ->assertSee($rapor->wali->user->name)
            ->assertSee($rapor->siswa->user->name);

        $this->get('/rapor/'.$rapor->slug)
            ->assertStatus(200)
            ->assertSee($rapor->wali->user->name)
            ->assertSee($rapor->siswa->user->name);
    }
}
