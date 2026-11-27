<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\OperationalSeeder;
use Database\Seeders\UserSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthAndRoleTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(UserSeeder::class);
        $this->seed(OperationalSeeder::class);
    }

    public function test_login_screen_can_be_rendered(): void
    {
        $response = $this->get('/login');
        $response->assertStatus(200);
        $response->assertSee('Selamat Datang di SIPEJA');
    }

    public function test_user_can_authenticate_using_the_login_form(): void
    {
        $response = $this->post('/login', [
            'email' => 'admin@sipeja.id',
            'password' => 'password',
        ]);

        $this->assertAuthenticated();
        $response->assertRedirect(route('dashboard'));
    }

    public function test_user_cannot_authenticate_with_invalid_password(): void
    {
        $response = $this->post('/login', [
            'email' => 'admin@sipeja.id',
            'password' => 'wrong-password-123',
        ]);

        $this->assertGuest();
        $response->assertSessionHasErrors('email');
    }

    public function test_user_can_logout(): void
    {
        $user = User::where('email', 'admin@sipeja.id')->first();

        $response = $this->actingAs($user)->post('/logout');

        $this->assertGuest();
        $response->assertRedirect(route('login'));
    }

    public function test_admin_has_access_to_user_management(): void
    {
        $admin = User::where('role', 'admin')->first();

        $response = $this->actingAs($admin)->get('/pengguna');
        $response->assertStatus(200);
        $response->assertSee('Manajemen Pengguna Sistem');
    }

    public function test_bendahara_is_forbidden_from_user_management(): void
    {
        $bendahara = User::where('role', 'bendahara')->first();

        // Must return 403 Forbidden
        $response = $this->actingAs($bendahara)->get('/pengguna');
        $response->assertStatus(403);
    }

    public function test_bendahara_can_access_keuangan_and_laporan(): void
    {
        $bendahara = User::where('role', 'bendahara')->first();

        $response = $this->actingAs($bendahara)->get('/keuangan');
        $response->assertStatus(200);

        $response2 = $this->actingAs($bendahara)->get('/laporan');
        $response2->assertStatus(200);
    }

    public function test_petugas_is_forbidden_from_keuangan_and_user_management(): void
    {
        $petugas = User::where('role', 'petugas')->first();

        $response = $this->actingAs($petugas)->get('/keuangan');
        $response->assertStatus(403);

        $response2 = $this->actingAs($petugas)->get('/pengguna');
        $response2->assertStatus(403);
    }

    public function test_petugas_can_access_penugasan_and_forbidden_from_aset(): void
    {
        $petugas = User::where('role', 'petugas')->first();

        $response = $this->actingAs($petugas)->get('/penugasan');
        $response->assertStatus(200);

        // Berdasarkan Ketentuan Tahap 5: Hanya Admin yang dapat mengelola data aset dan stok. Pengguna lain 403.
        $response2 = $this->actingAs($petugas)->get('/aset-dan-perlengkapan');
        $response2->assertStatus(403);
    }

    public function test_ketua_rw_can_access_kabar_duka_and_keuangan_scoped_to_their_rw(): void
    {
        $ketuaRw = User::where('role', 'ketua_rw')->where('rw', '03')->first();

        $response = $this->actingAs($ketuaRw)->get('/laporan-kabar-duka');
        $response->assertStatus(200);
        $response->assertSee('RW 03');

        $response2 = $this->actingAs($ketuaRw)->get('/keuangan');
        $response2->assertStatus(200);
        $response2->assertSee('RW 03');
    }

    public function test_ketua_rw_is_forbidden_from_penugasan_and_user_management(): void
    {
        $ketuaRw = User::where('role', 'ketua_rw')->first();

        $response = $this->actingAs($ketuaRw)->get('/penugasan');
        $response->assertStatus(403);

        $response2 = $this->actingAs($ketuaRw)->get('/pengguna');
        $response2->assertStatus(403);
    }

    public function test_admin_can_create_new_user(): void
    {
        $admin = User::where('role', 'admin')->first();

        $response = $this->actingAs($admin)->post('/pengguna', [
            'name' => 'Warga Baru Tes',
            'email' => 'warga.baru.tes@sipeja.id',
            'password' => 'secret123',
            'role' => 'petugas',
            'phone' => '089988776655',
            'is_active' => true,
        ]);

        $response->assertRedirect(route('pengguna.index'));
        $this->assertDatabaseHas('users', [
            'email' => 'warga.baru.tes@sipeja.id',
            'role' => 'petugas',
        ]);
    }

    public function test_admin_cannot_delete_own_account(): void
    {
        $admin = User::where('role', 'admin')->first();

        $response = $this->actingAs($admin)->delete('/pengguna/' . $admin->id);

        $response->assertSessionHas('error');
        $this->assertDatabaseHas('users', [
            'id' => $admin->id,
        ]);
    }

    public function test_admin_can_delete_other_user(): void
    {
        $admin = User::where('role', 'admin')->first();
        $target = User::where('email', 'petugas@sipeja.id')->first();

        $response = $this->actingAs($admin)->delete('/pengguna/' . $target->id);
        $response->assertRedirect(route('pengguna.index'));
        $this->assertDatabaseMissing('users', [
            'id' => $target->id,
        ]);
    }

    public function test_admin_dashboard_displays_all_required_metrics(): void
    {
        $admin = User::where('role', 'admin')->first();

        $response = $this->actingAs($admin)->get('/dashboard');
        $response->assertStatus(200);
        $response->assertSee('Total Kabar Duka');
        $response->assertSee('Sedang Diproses');
        $response->assertSee('Pengurusan Selesai');
        $response->assertSee('Total Aset');
        $response->assertSee('Peringatan Stok Menipis');
        $response->assertSee('Total Pemasukan Kas');
        $response->assertSee('Total Pengeluaran Kas');
    }

    public function test_bendahara_dashboard_displays_all_required_metrics(): void
    {
        $bendahara = User::where('role', 'bendahara')->first();

        $response = $this->actingAs($bendahara)->get('/dashboard');
        $response->assertStatus(200);
        $response->assertSee('Total Pemasukan Kas');
        $response->assertSee('Total Pengeluaran Kas');
        $response->assertSee('Saldo Kas Rukun Kematian');
        $response->assertSee('KK Sudah Membayar Iuran');
        $response->assertSee('KK Belum Membayar Iuran');
        $response->assertSee('Transaksi Kas');
    }

    public function test_petugas_dashboard_displays_all_required_metrics(): void
    {
        $petugas = User::where('role', 'petugas')->first();

        $response = $this->actingAs($petugas)->get('/dashboard');
        $response->assertStatus(200);
        $response->assertSee('Total Tugas Diberikan');
        $response->assertSee('Tugas Menunggu Respon');
        $response->assertSee('Sedang Dikerjakan');
        $response->assertSee('Tugas Selesai');
        $response->assertSee('Daftar Tugas Penugasan Anda');
    }

    public function test_ketua_rw_dashboard_displays_all_required_metrics_scoped(): void
    {
        $ketuaRw = User::where('role', 'ketua_rw')->where('rw', '03')->first();

        $response = $this->actingAs($ketuaRw)->get('/dashboard');
        $response->assertStatus(200);
        $response->assertSee('Wilayah Kewenangan: RW 03');
        $response->assertSee('Total Kabar Duka di RW 03');
        $response->assertSee('Pengurusan Berlangsung');
        $response->assertSee('Pengurusan Selesai');
        $response->assertSee('Kas Masuk dari Warga RW 03');
        $response->assertSee('Informasi Laporan Kabar Duka Terbaru di RW 03');
    }
}
