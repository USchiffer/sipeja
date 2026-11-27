<?php

namespace Tests\Feature;

use App\Models\Aset;
use App\Models\KasTransaksi;
use App\Models\KepalaKeluarga;
use App\Models\LaporanKabarDuka;
use App\Models\Penugasan;
use App\Models\User;
use Database\Seeders\OperationalSeeder;
use Database\Seeders\UserSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LaporanTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;
    protected User $bendahara;
    protected User $petugas;
    protected User $ketuaRw;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(UserSeeder::class);
        $this->seed(OperationalSeeder::class);

        $this->admin = User::where('role', 'admin')->first();
        $this->bendahara = User::where('role', 'bendahara')->first();
        $this->petugas = User::where('role', 'petugas')->first();
        $this->ketuaRw = User::where('role', 'ketua_rw')->where('rw', '03')->first();
    }

    /**
     * Admin can access all 4 types of reports.
     */
    public function test_admin_can_access_all_four_reports(): void
    {
        // 1. Kabar Duka
        $resKabarDuka = $this->actingAs($this->admin)->get(route('laporan', ['jenis' => 'kabar-duka']));
        $resKabarDuka->assertStatus(200);
        $resKabarDuka->assertSee('Laporan Kabar Duka');

        // 2. Penugasan
        $resPenugasan = $this->actingAs($this->admin)->get(route('laporan', ['jenis' => 'penugasan']));
        $resPenugasan->assertStatus(200);
        $resPenugasan->assertSee('Laporan Penugasan');

        // 3. Aset & Perlengkapan
        $resAset = $this->actingAs($this->admin)->get(route('laporan', ['jenis' => 'aset-perlengkapan']));
        $resAset->assertStatus(200);
        $resAset->assertSee('Laporan Aset');

        // 4. Keuangan
        $resKeuangan = $this->actingAs($this->admin)->get(route('laporan', ['jenis' => 'keuangan']));
        $resKeuangan->assertStatus(200);
        $resKeuangan->assertSee('Laporan Keuangan');
    }

    /**
     * Bendahara can access Laporan Keuangan.
     */
    public function test_bendahara_can_access_laporan_keuangan(): void
    {
        $response = $this->actingAs($this->bendahara)->get(route('laporan', ['jenis' => 'keuangan']));
        $response->assertStatus(200);
        $response->assertSee('Total Pemasukan');
        $response->assertSee('Total Pengeluaran');
        $response->assertSee('Saldo Kas');
    }

    /**
     * Ketua RW can only see reports scoped to their RW.
     */
    public function test_ketua_rw_can_access_reports_scoped_to_their_rw(): void
    {
        $response = $this->actingAs($this->ketuaRw)->get(route('laporan', ['jenis' => 'kabar-duka']));
        $response->assertStatus(200);
        $response->assertSee('RW 03');

        // Ketua RW RW 03 must not see data exclusively from RW 05
        $rw05Report = LaporanKabarDuka::where('rw', '05')->first();
        if ($rw05Report) {
            $response->assertDontSee($rw05Report->nama_jenazah);
        }
    }

    /**
     * Petugas can only view their own assigned tasks report.
     */
    public function test_petugas_can_only_view_their_own_tasks_report(): void
    {
        $response = $this->actingAs($this->petugas)->get(route('laporan', ['jenis' => 'penugasan']));
        $response->assertStatus(200);
        $response->assertSee($this->petugas->name);

        // Create a task for another officer
        $otherPetugas = User::create([
            'name' => 'Petugas Lain',
            'email' => 'other.petugas@sipeja.id',
            'password' => bcrypt('password'),
            'role' => 'petugas',
        ]);

        $otherTask = Penugasan::create([
            'petugas_id' => $otherPetugas->id,
            'judul_tugas' => 'Tugas Khusus Petugas Lain',
            'tim_nama' => 'Tim Cadangan',
            'lokasi' => 'Lokasi Lain',
            'status' => 'proses',
            'tanggal_penugasan' => now(),
        ]);

        $response2 = $this->actingAs($this->petugas)->get(route('laporan', ['jenis' => 'penugasan']));
        $response2->assertStatus(200);
        $response2->assertDontSee('Tugas Khusus Petugas Lain');
    }

    /**
     * Filter and search in Laporan Kabar Duka.
     */
    public function test_filter_and_search_in_laporan_kabar_duka(): void
    {
        $sample = LaporanKabarDuka::first();

        $response = $this->actingAs($this->admin)->get(route('laporan', [
            'jenis' => 'kabar-duka',
            'search' => $sample->nama_jenazah,
            'rw' => $sample->rw,
        ]));

        $response->assertStatus(200);
        $response->assertSee($sample->nama_jenazah);
    }

    /**
     * Filter and balance calculation in Laporan Keuangan.
     */
    public function test_filter_and_balance_calculation_in_laporan_keuangan(): void
    {
        $totalPemasukan = (float) KasTransaksi::where('jenis', 'pemasukan')->sum('nominal');
        $totalPengeluaran = (float) KasTransaksi::where('jenis', 'pengeluaran')->sum('nominal');
        $expectedSaldo = $totalPemasukan - $totalPengeluaran;

        $response = $this->actingAs($this->admin)->get(route('laporan', [
            'jenis' => 'keuangan',
            'tahun' => now()->year,
        ]));

        $response->assertStatus(200);
        $response->assertSee('Rp ' . number_format($expectedSaldo, 0, ',', '.'), false);
    }

    /**
     * Laporan Aset dan Perlengkapan displays low stock alert items.
     */
    public function test_laporan_aset_dan_perlengkapan_displays_data_and_low_stock(): void
    {
        $lowItem = Aset::where('kode_aset', 'AST-KPR-01')->first();

        $response = $this->actingAs($this->admin)->get(route('laporan', [
            'jenis' => 'aset-perlengkapan',
        ]));

        $response->assertStatus(200);
        $response->assertSee('Daftar Aset Tetap');
        $response->assertSee('Daftar Perlengkapan');
        if ($lowItem) {
            $response->assertSee($lowItem->nama_barang);
            $response->assertSee('Hampir Habis');
        }
    }

    /**
     * Print report view returns valid printable HTML with SIPEJA kop.
     */
    public function test_cetak_laporan_returns_printable_html_with_kop(): void
    {
        $response = $this->actingAs($this->admin)->get(route('laporan.cetak', [
            'jenis' => 'kabar-duka',
        ]));

        $response->assertStatus(200);
        $response->assertSee('SIPEJA - SISTEM INFORMASI PENGURUSAN JENAZAH');
        $response->assertSee('LAPORAN KABAR DUKA &amp; PENGURUSAN JENAZAH', false);
        $response->assertSee('window.print()', false);
    }

    /**
     * Export PDF returns valid PDF stream download.
     */
    public function test_export_pdf_returns_valid_pdf_download(): void
    {
        // Test Kabar Duka PDF
        $responseKd = $this->actingAs($this->admin)->get(route('laporan.pdf', [
            'jenis' => 'kabar-duka',
        ]));
        $responseKd->assertStatus(200);
        $responseKd->assertHeader('content-type', 'application/pdf');

        // Test Keuangan PDF
        $responseKeu = $this->actingAs($this->admin)->get(route('laporan.pdf', [
            'jenis' => 'keuangan',
        ]));
        $responseKeu->assertStatus(200);
        $responseKeu->assertHeader('content-type', 'application/pdf');
    }
}
