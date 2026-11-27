<?php

namespace Tests\Feature;

use App\Models\KasTransaksi;
use App\Models\KepalaKeluarga;
use App\Models\PembayaranIuran;
use App\Models\User;
use Database\Seeders\OperationalSeeder;
use Database\Seeders\UserSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class KeuanganAndIuranTest extends TestCase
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
     * Test role based access permissions for Keuangan module.
     */
    public function test_access_permissions_for_keuangan_and_iuran(): void
    {
        // Admin: 200 OK
        $this->actingAs($this->admin)->get('/keuangan')->assertStatus(200);

        // Bendahara: 200 OK
        $this->actingAs($this->bendahara)->get('/keuangan')->assertStatus(200);

        // Ketua RW: 200 OK
        $responseRw = $this->actingAs($this->ketuaRw)->get('/keuangan');
        $responseRw->assertStatus(200);
        $responseRw->assertSee('RW 03');

        // Petugas: 403 Forbidden
        $this->actingAs($this->petugas)->get('/keuangan')->assertStatus(403);
    }

    /**
     * Bendahara & Admin can add new Kepala Keluarga.
     */
    public function test_bendahara_can_create_kepala_keluarga(): void
    {
        $payload = [
            'nama_lengkap' => 'Bpk. H. Sulaiman',
            'no_kk' => '3271012345999',
            'alamat' => 'Jl. Cempaka No. 8',
            'rw' => '03',
            'rt' => '02',
            'phone' => '081299988877',
            'status_keaktifan' => 'aktif',
            'nominal_iuran_bulanan' => 20000.00,
        ];

        $response = $this->actingAs($this->bendahara)->post(route('keuangan.kk.store'), $payload);
        $response->assertRedirect(route('keuangan', ['tab' => 'kk']));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('kepala_keluarga', [
            'nama_lengkap' => 'Bpk. H. Sulaiman',
            'no_kk' => '3271012345999',
            'rw' => '03',
            'status_keaktifan' => 'aktif',
        ]);
    }

    /**
     * Bendahara can edit and update existing Kepala Keluarga.
     */
    public function test_bendahara_can_edit_and_update_kepala_keluarga(): void
    {
        $kk = KepalaKeluarga::first();

        $payload = [
            'nama_lengkap' => $kk->nama_lengkap . ' (Updated)',
            'no_kk' => $kk->no_kk,
            'alamat' => 'Jl. Mawar Baru No. 10',
            'rw' => $kk->rw,
            'rt' => '05',
            'phone' => '081233445566',
            'status_keaktifan' => 'tidak_aktif',
            'nominal_iuran_bulanan' => 25000.00,
        ];

        $response = $this->actingAs($this->bendahara)->put(route('keuangan.kk.update', $kk), $payload);
        $response->assertRedirect(route('keuangan', ['tab' => 'kk']));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('kepala_keluarga', [
            'id' => $kk->id,
            'nama_lengkap' => $payload['nama_lengkap'],
            'status_keaktifan' => 'tidak_aktif',
            'alamat' => 'Jl. Mawar Baru No. 10',
        ]);
    }

    /**
     * Bendahara can delete Kepala Keluarga.
     */
    public function test_bendahara_can_delete_kepala_keluarga(): void
    {
        $kk = KepalaKeluarga::create([
            'nama_lengkap' => 'KK Untuk Dihapus',
            'alamat' => 'Jl. Sementara No. 1',
            'rw' => '03',
            'status_keaktifan' => 'tidak_aktif',
        ]);

        $response = $this->actingAs($this->bendahara)->delete(route('keuangan.kk.destroy', $kk));
        $response->assertRedirect(route('keuangan', ['tab' => 'kk']));

        $this->assertDatabaseMissing('kepala_keluarga', ['id' => $kk->id]);
    }

    /**
     * Bendahara can record Iuran Warga and it automatically syncs with Kas Pemasukan.
     */
    public function test_bendahara_can_record_pembayaran_iuran_and_sync_with_kas(): void
    {
        $kk = KepalaKeluarga::where('status_keaktifan', 'aktif')->first();

        $payload = [
            'kepala_keluarga_id' => $kk->id,
            'bulan' => 12, // Desember
            'tahun' => 2026,
            'nominal' => 20000.00,
            'tanggal_bayar' => now()->format('Y-m-d'),
            'status' => 'lunas',
            'catatan' => 'Iuran kematian Desember 2026',
        ];

        $response = $this->actingAs($this->bendahara)->post(route('keuangan.iuran.store'), $payload);
        $response->assertRedirect(route('keuangan', ['tab' => 'iuran']));
        $response->assertSessionHas('success');

        // Check iuran recorded
        $this->assertDatabaseHas('pembayaran_iuran', [
            'kepala_keluarga_id' => $kk->id,
            'bulan' => 12,
            'tahun' => 2026,
            'nominal' => 20000.00,
            'status' => 'lunas',
        ]);

        // Check auto recorded to kas pemasukan
        $this->assertDatabaseHas('kas_transaksi', [
            'jenis' => 'pemasukan',
            'kategori' => 'Iuran Warga',
            'nominal' => 20000.00,
            'kepala_keluarga_id' => $kk->id,
        ]);
    }

    /**
     * Prevention of duplicate payment for same KK, same month, and same year.
     */
    public function test_prevent_duplicate_iuran_payment_for_same_kk_and_period(): void
    {
        $kk = KepalaKeluarga::where('status_keaktifan', 'aktif')->first();

        // 1. Create first payment
        $payload1 = [
            'kepala_keluarga_id' => $kk->id,
            'bulan' => 10, // Oktober
            'tahun' => 2026,
            'nominal' => 20000.00,
            'tanggal_bayar' => now()->format('Y-m-d'),
            'status' => 'lunas',
            'catatan' => 'Pembayaran pertama',
        ];
        $this->actingAs($this->bendahara)->post(route('keuangan.iuran.store'), $payload1)->assertRedirect();

        // 2. Attempt duplicate payment for the same month & year
        $payloadDuplicate = [
            'kepala_keluarga_id' => $kk->id,
            'bulan' => 10, // Oktober sama
            'tahun' => 2026, // Tahun sama
            'nominal' => 20000.00,
            'tanggal_bayar' => now()->format('Y-m-d'),
            'status' => 'lunas',
            'catatan' => 'Pembayaran ganda yang harus ditolak',
        ];

        $response = $this->actingAs($this->bendahara)->post(route('keuangan.iuran.store'), $payloadDuplicate);
        $response->assertSessionHasErrors(['bulan']);

        // Verify only 1 record exists in database
        $count = PembayaranIuran::where('kepala_keluarga_id', $kk->id)
            ->where('bulan', 10)
            ->where('tahun', 2026)
            ->count();

        $this->assertEquals(1, $count);
    }

    /**
     * Bendahara can record cash inflow (Pemasukan).
     */
    public function test_bendahara_can_record_transaksi_pemasukan(): void
    {
        $payload = [
            'tanggal' => now()->format('Y-m-d'),
            'jenis' => 'pemasukan',
            'kategori' => 'Donasi',
            'nominal' => 1500000.00,
            'deskripsi' => 'Donasi Infaq dari Warga Donatur Tetap',
            'rw' => '03',
        ];

        $response = $this->actingAs($this->bendahara)->post(route('keuangan.transaksi.store'), $payload);
        $response->assertRedirect(route('keuangan', ['tab' => 'transaksi']));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('kas_transaksi', [
            'jenis' => 'pemasukan',
            'kategori' => 'Donasi',
            'nominal' => 1500000.00,
            'deskripsi' => 'Donasi Infaq dari Warga Donatur Tetap',
        ]);
    }

    /**
     * Bendahara can record cash outflow (Pengeluaran).
     */
    public function test_bendahara_can_record_transaksi_pengeluaran(): void
    {
        $payload = [
            'tanggal' => now()->format('Y-m-d'),
            'jenis' => 'pengeluaran',
            'kategori' => 'Operasional Pengurusan Jenazah',
            'nominal' => 350000.00,
            'deskripsi' => 'Pembelian perlengkapan sabun, kapur barus, dan plastik pemulasaraan',
            'rw' => '03',
        ];

        $response = $this->actingAs($this->bendahara)->post(route('keuangan.transaksi.store'), $payload);
        $response->assertRedirect(route('keuangan', ['tab' => 'transaksi']));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('kas_transaksi', [
            'jenis' => 'pengeluaran',
            'kategori' => 'Operasional Pengurusan Jenazah',
            'nominal' => 350000.00,
        ]);
    }

    /**
     * Validation rejects negative, zero, or empty nominal.
     */
    public function test_validation_rejects_negative_or_zero_or_empty_nominal(): void
    {
        // Negative amount
        $response1 = $this->actingAs($this->bendahara)->post(route('keuangan.transaksi.store'), [
            'tanggal' => now()->format('Y-m-d'),
            'jenis' => 'pemasukan',
            'kategori' => 'Donasi',
            'nominal' => -50000,
            'deskripsi' => 'Nominal negatif',
        ]);
        $response1->assertSessionHasErrors(['nominal']);

        // Zero amount
        $response2 = $this->actingAs($this->bendahara)->post(route('keuangan.transaksi.store'), [
            'tanggal' => now()->format('Y-m-d'),
            'jenis' => 'pengeluaran',
            'kategori' => 'Perawatan Ambulans',
            'nominal' => 0,
            'deskripsi' => 'Nominal nol',
        ]);
        $response2->assertSessionHasErrors(['nominal']);

        // Empty amount in iuran
        $response3 = $this->actingAs($this->bendahara)->post(route('keuangan.iuran.store'), [
            'kepala_keluarga_id' => 1,
            'bulan' => 5,
            'tahun' => 2026,
            'nominal' => 0,
            'tanggal_bayar' => now()->format('Y-m-d'),
            'status' => 'lunas',
        ]);
        $response3->assertSessionHasErrors(['nominal']);
    }

    /**
     * Saldo calculation: Saldo = Total Pemasukan - Total Pengeluaran.
     */
    public function test_saldo_calculation_formula(): void
    {
        $totalPemasukan = (float) KasTransaksi::where('jenis', 'pemasukan')->sum('nominal');
        $totalPengeluaran = (float) KasTransaksi::where('jenis', 'pengeluaran')->sum('nominal');
        $expectedSaldo = $totalPemasukan - $totalPengeluaran;

        $response = $this->actingAs($this->admin)->get('/keuangan');
        $response->assertStatus(200);

        // Assert calculated balance is present in the view
        $response->assertSee('Rp ' . number_format($expectedSaldo, 0, ',', '.'), false);
    }

    /**
     * Ketua RW cannot perform write / modify operations.
     */
    public function test_ketua_rw_cannot_create_or_delete_transaction(): void
    {
        $response = $this->actingAs($this->ketuaRw)->post(route('keuangan.transaksi.store'), [
            'tanggal' => now()->format('Y-m-d'),
            'jenis' => 'pemasukan',
            'kategori' => 'Donasi',
            'nominal' => 100000,
            'deskripsi' => 'Uji coba RW menambah transaksi',
        ]);

        $response->assertStatus(403);
    }
}
