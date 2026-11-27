<?php

namespace Tests\Feature;

use App\Models\LaporanKabarDuka;
use App\Models\Penugasan;
use App\Models\RiwayatPenugasan;
use App\Models\User;
use Database\Seeders\OperationalSeeder;
use Database\Seeders\UserSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LaporanAndPenugasanTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(UserSeeder::class);
        $this->seed(OperationalSeeder::class);
    }

    public function test_admin_can_view_laporan_kabar_duka_index(): void
    {
        $admin = User::where('role', 'admin')->first();

        $response = $this->actingAs($admin)->get('/laporan-kabar-duka');
        $response->assertStatus(200);
        $response->assertSee('Daftar Laporan Kabar Duka');
    }

    public function test_admin_can_create_laporan_kabar_duka(): void
    {
        $admin = User::where('role', 'admin')->first();

        $response = $this->actingAs($admin)->post('/laporan-kabar-duka', [
            'nama_jenazah' => 'Bpk. H. Abdullah Qosim (Alm)',
            'jenis_kelamin' => 'L',
            'usia' => 70,
            'alamat_duka' => 'Jl. Cempaka Putih No. 15',
            'rt' => '02',
            'rw' => '03',
            'tanggal_wafat' => '2026-11-17 10:00:00',
            'nama_pelapor' => 'Faisal Qosim (Anak)',
            'kontak_pelapor' => '081298765432',
            'keterangan' => 'Rencana dimakamkan bakda Ashar di TPU As-Salam.',
        ]);

        $this->assertDatabaseHas('laporan_kabar_duka', [
            'nama_jenazah' => 'Bpk. H. Abdullah Qosim (Alm)',
            'rw' => '03',
            'nama_pelapor' => 'Faisal Qosim (Anak)',
        ]);

        $created = LaporanKabarDuka::where('nama_jenazah', 'Bpk. H. Abdullah Qosim (Alm)')->first();
        $response->assertRedirect(route('laporan-kabar-duka.show', $created));
    }

    public function test_ketua_rw_can_create_laporan_kabar_duka_in_their_rw(): void
    {
        $ketuaRw = User::where('role', 'ketua_rw')->where('rw', '03')->first();

        // Dapat mengakses halaman create
        $resCreate = $this->actingAs($ketuaRw)->get(route('laporan-kabar-duka.create'));
        $resCreate->assertStatus(200);

        // Dapat menyimpan laporan kabar duka
        $response = $this->actingAs($ketuaRw)->post('/laporan-kabar-duka', [
            'nama_jenazah' => 'Ibu Hj. Aminah (Almh)',
            'jenis_kelamin' => 'P',
            'usia' => 65,
            'alamat_duka' => 'Jl. Dahlia No. 4',
            'rt' => '01',
            'rw' => '03',
            'tanggal_wafat' => '2026-11-17 11:30:00',
            'nama_pelapor' => 'Rahmat (Suami)',
            'kontak_pelapor' => '081233445566',
            'keterangan' => 'Laporan dari Ketua RW 03.',
        ]);

        $this->assertDatabaseHas('laporan_kabar_duka', [
            'nama_jenazah' => 'Ibu Hj. Aminah (Almh)',
            'rw' => '03',
            'nama_pelapor' => 'Rahmat (Suami)',
        ]);

        $created = LaporanKabarDuka::where('nama_jenazah', 'Ibu Hj. Aminah (Almh)')->first();
        $response->assertRedirect(route('laporan-kabar-duka.show', $created));
    }

    public function test_admin_can_update_laporan_kabar_duka(): void
    {
        $admin = User::where('role', 'admin')->first();
        $laporan = LaporanKabarDuka::first();

        $response = $this->actingAs($admin)->put('/laporan-kabar-duka/' . $laporan->id, [
            'nama_jenazah' => 'Nama Jenazah Diperbarui',
            'jenis_kelamin' => 'L',
            'usia' => 69,
            'alamat_duka' => 'Alamat baru No. 99',
            'rt' => '05',
            'rw' => '03',
            'tanggal_wafat' => '2026-11-17 09:00:00',
            'status' => 'proses',
            'tahap_pengurusan' => 'Proses Mengkafani',
            'nama_pelapor' => 'Keluarga Baru',
            'kontak_pelapor' => '081211112222',
            'keterangan' => 'Catatan diperbarui.',
        ]);

        $response->assertRedirect(route('laporan-kabar-duka.show', $laporan));
        $this->assertDatabaseHas('laporan_kabar_duka', [
            'id' => $laporan->id,
            'nama_jenazah' => 'Nama Jenazah Diperbarui',
            'tahap_pengurusan' => 'Proses Mengkafani',
        ]);
    }

    public function test_admin_can_delete_laporan_kabar_duka(): void
    {
        $admin = User::where('role', 'admin')->first();
        $laporan = LaporanKabarDuka::first();

        $response = $this->actingAs($admin)->delete('/laporan-kabar-duka/' . $laporan->id);
        $response->assertRedirect(route('laporan-kabar-duka.index'));
        $this->assertDatabaseMissing('laporan_kabar_duka', [
            'id' => $laporan->id,
        ]);
    }

    public function test_search_and_filter_laporan_kabar_duka(): void
    {
        $admin = User::where('role', 'admin')->first();

        // Search by citizen name
        $response = $this->actingAs($admin)->get('/laporan-kabar-duka?search=Ahmad');
        $response->assertStatus(200);
        $response->assertSee('Ahmad Fauzi');

        // Filter by RW
        $response2 = $this->actingAs($admin)->get('/laporan-kabar-duka?rw=03');
        $response2->assertStatus(200);
        $response2->assertSee('RW 03');
    }

    public function test_ketua_rw_cannot_view_other_rw_detail(): void
    {
        $ketuaRw03 = User::where('role', 'ketua_rw')->where('rw', '03')->first();
        $laporanRw05 = LaporanKabarDuka::where('rw', '05')->first();

        // Must return 403 Forbidden
        $response = $this->actingAs($ketuaRw03)->get('/laporan-kabar-duka/' . $laporanRw05->id);
        $response->assertStatus(403);
    }

    public function test_admin_can_create_penugasan_for_laporan(): void
    {
        $admin = User::where('role', 'admin')->first();
        $petugas = User::where('role', 'petugas')->first();
        $laporan = LaporanKabarDuka::where('status', 'menunggu')->first() ?: LaporanKabarDuka::first();

        $response = $this->actingAs($admin)->post('/penugasan', [
            'laporan_kabar_duka_id' => $laporan->id,
            'petugas_id' => $petugas->id,
            'nama_sopir' => 'Bpk. Subagio (Driver Ambulans)',
            'judul_tugas' => 'Fardhu Kifayah dan Pengantaran Jenazah',
            'tim_nama' => 'Tim Fardhu Kifayah Putra',
            'tanggal_penugasan' => '2026-11-17 11:00:00',
            'catatan' => 'Bawa 1 paket kain kafan pria dan koordinasi liang lahat.',
        ]);

        $this->assertDatabaseHas('penugasan', [
            'laporan_kabar_duka_id' => $laporan->id,
            'petugas_id' => $petugas->id,
            'nama_sopir' => 'Bpk. Subagio (Driver Ambulans)',
            'judul_tugas' => 'Fardhu Kifayah dan Pengantaran Jenazah',
        ]);

        // Check that initial history is recorded
        $penugasan = Penugasan::where('judul_tugas', 'Fardhu Kifayah dan Pengantaran Jenazah')->first();
        $this->assertDatabaseHas('riwayat_penugasan', [
            'penugasan_id' => $penugasan->id,
            'status_baru' => 'menunggu',
        ]);
        $response->assertRedirect(route('penugasan.show', $penugasan));
    }

    public function test_petugas_can_view_their_own_task_and_cannot_view_others(): void
    {
        $petugas = User::where('role', 'petugas')->first();
        $myTask = Penugasan::where('petugas_id', $petugas->id)->first();

        $response = $this->actingAs($petugas)->get('/penugasan/' . $myTask->id);
        $response->assertStatus(200);
        $response->assertSee($myTask->judul_tugas);

        // Another officer task
        $otherOfficer = User::create([
            'name' => 'Petugas Lain',
            'email' => 'petugas.lain@sipeja.id',
            'password' => 'secret123',
            'role' => 'petugas',
            'is_active' => true,
        ]);

        $otherTask = Penugasan::create([
            'laporan_kabar_duka_id' => $myTask->laporan_kabar_duka_id,
            'petugas_id' => $otherOfficer->id,
            'judul_tugas' => 'Tugas Rahasia Petugas Lain',
            'tim_nama' => 'Tim Khusus',
            'lokasi' => 'Lokasi Rahasia',
            'status' => 'menunggu',
            'tanggal_penugasan' => now(),
        ]);

        // Attempting to view other officer task must return 403
        $response2 = $this->actingAs($petugas)->get('/penugasan/' . $otherTask->id);
        $response2->assertStatus(403);
    }

    public function test_petugas_can_update_task_status_and_records_history(): void
    {
        $petugas = User::where('role', 'petugas')->first();
        $task = Penugasan::where('petugas_id', $petugas->id)->first();

        $response = $this->actingAs($petugas)->post('/penugasan/' . $task->id . '/status', [
            'status' => 'selesai',
            'catatan' => 'Pemulasaraan dan pemakaman telah selesai dilakukan dengan baik.',
        ]);

        $response->assertRedirect(route('penugasan.show', $task));

        // Check updated status in database
        $this->assertDatabaseHas('penugasan', [
            'id' => $task->id,
            'status' => 'selesai',
        ]);

        // Check history record created
        $this->assertDatabaseHas('riwayat_penugasan', [
            'penugasan_id' => $task->id,
            'status_baru' => 'selesai',
            'user_id' => $petugas->id,
        ]);

        // Check synced status on linked LaporanKabarDuka
        $this->assertDatabaseHas('laporan_kabar_duka', [
            'id' => $task->laporan_kabar_duka_id,
            'status' => 'selesai',
        ]);
    }
}
