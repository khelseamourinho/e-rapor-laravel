<?php

namespace Tests\Feature;

use App\Models\Guru;
use App\Models\Siswa;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Pastikan rute awal mengarahkan tamu ke login dan user ke halaman utama rolenya.
     */
    public function test_root_redirects_guests_to_login_and_authenticated_users_by_role(): void
    {
        $this->get('/')->assertRedirect('/login');

        $admin = User::factory()->admin()->create();
        $guru = Guru::factory()->create();
        $siswa = Siswa::factory()->create();

        $this->actingAs($admin)->get('/')->assertRedirect('/kelola_user');
        $this->actingAs($guru->user)->get('/')->assertRedirect('/kelola_rapor');
        $this->actingAs($siswa->user)->get('/')->assertRedirect('/daftar_rapor');
    }
}
