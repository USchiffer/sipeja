<?php

namespace Tests\Feature;

use App\Models\Aset;
use App\Models\TransaksiStok;
use App\Models\User;
use Database\Seeders\OperationalSeeder;
use Database\Seeders\UserSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AsetAndPerlengkapanTest extends TestCase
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
        $this->ketuaRw = User::where('role', 'ketua_rw')->first();
    }

    /**
     * Non-admin roles (Bendahara, Petugas, Ketua RW) must receive 403 Forbidden.
     */
    public function test_only_admin_can_access_aset_and_perlengkapan(): void
    {
        // Admin: 200 OK
        $responseAdmin = $this->actingAs($this->admin)->get('/aset-dan-perlengkapan');
        $responseAdmin->assertStatus(200);
        $responseAdmin->assertSee('Aset & Perlengkapan Jenazah');

        // Bendahara: 403
        $this->actingAs($this->bendahara)->get('/aset-dan-perlengkapan')->assertStatus(403);

        // Petugas: 403
        $this->actingAs($this->petugas)->get('/aset-dan-perlengkapan')->assertStatus(403);

        // Ketua RW: 403
        $this->actingAs($this->ketuaRw)->get('/aset-dan-perlengkapan')->assertStatus(403);
    }

    /**
     * Admin can view and create new Aset Tetap.
     */
    public function test_admin_can_create_aset(): void
    {
        $this->actingAs($this->admin)->get(route('aset.create'))->assertStatus(200);

        $payload = [
            'nama_barang' => 'Ambulans Jenazah Baru VIP',
            'kategori' => 'Ambulans',
            'stok' => 1,
            'satuan' => 'Unit',
            'kondisi' => 'Siap Pakai',
            'keterangan' => 'Plat B 9999 SJP warna putih',
        ];

        $response = $this->actingAs($this->admin)->post(route('aset.store'), $payload);
        $response->assertRedirect(route('aset-dan-perlengkapan', ['tab' => 'aset']));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('aset', [
            'nama_barang' => 'Ambulans Jenazah Baru VIP',
            'tipe' => 'aset',
            'kategori' => 'Ambulans',
            'stok' => 1,
            'kondisi' => 'Siap Pakai',
        ]);
    }

    /**
     * Admin can edit and update existing Aset Tetap.
     */
    public function test_admin_can_edit_and_update_aset(): void
    {
        $aset = Aset::aset()->first();

        $this->actingAs($this->admin)->get(route('aset.edit', $aset))->assertStatus(200);

        $payload = [
            'nama_barang' => $aset->nama_barang . ' (Diperbarui)',
            'kategori' => $aset->kategori,
            'stok' => 3,
            'satuan' => 'Unit',
            'kondisi' => 'Perlu Perbaikan',
            'keterangan' => 'Servis berkala mesin ambulans',
        ];

        $response = $this->actingAs($this->admin)->put(route('aset.update', $aset), $payload);
        $response->assertRedirect(route('aset-dan-perlengkapan', ['tab' => 'aset']));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('aset', [
            'id' => $aset->id,
            'nama_barang' => $payload['nama_barang'],
            'kondisi' => 'Perlu Perbaikan',
            'stok' => 3,
        ]);
    }

    /**
     * Admin can delete an Aset Tetap.
     */
    public function test_admin_can_delete_aset(): void
    {
        $aset = Aset::create([
            'kode_aset' => 'AST-TMP-01',
            'tipe' => 'aset',
            'nama_barang' => 'Keranda Cadangan',
            'kategori' => 'Keranda',
            'stok' => 1,
            'minimum_stok' => 1,
            'satuan' => 'Unit',
            'kondisi' => 'Rusak',
        ]);

        $response = $this->actingAs($this->admin)->delete(route('aset.destroy', $aset));
        $response->assertRedirect(route('aset-dan-perlengkapan', ['tab' => 'aset']));

        $this->assertDatabaseMissing('aset', ['id' => $aset->id]);
    }

    /**
     * Admin can search and filter Aset Tetap.
     */
    public function test_admin_can_search_and_filter_aset(): void
    {
        $response = $this->actingAs($this->admin)->get(route('aset-dan-perlengkapan', [
            'tab' => 'aset',
            'search' => 'Ambulans',
        ]));

        $response->assertStatus(200);
        $response->assertSee('Ambulans');
    }

    /**
     * Admin can create new Perlengkapan and initial stock transaction is automatically recorded.
     */
    public function test_admin_can_create_perlengkapan_and_initial_stock_is_recorded(): void
    {
        $this->actingAs($this->admin)->get(route('perlengkapan.create'))->assertStatus(200);

        $payload = [
            'nama_barang' => 'Kain Kafan Mori Tebal Grade A',
            'kategori' => 'Kain Kafan',
            'stok' => 20,
            'satuan' => 'Roll',
            'minimum_stok' => 5,
            'keterangan' => 'Kain mori premium 100% katun',
        ];

        $response = $this->actingAs($this->admin)->post(route('perlengkapan.store'), $payload);
        $response->assertRedirect(route('aset-dan-perlengkapan', ['tab' => 'perlengkapan']));
        $response->assertSessionHas('success');

        $perlengkapan = Aset::where('nama_barang', 'Kain Kafan Mori Tebal Grade A')->first();
        $this->assertNotNull($perlengkapan);
        $this->assertEquals('perlengkapan', $perlengkapan->tipe);
        $this->assertEquals(20, $perlengkapan->stok);

        // Verify initial transaction recorded
        $this->assertDatabaseHas('transaksi_stok', [
            'aset_id' => $perlengkapan->id,
            'jenis' => 'masuk',
            'jumlah' => 20,
            'stok_sebelum' => 0,
            'stok_sesudah' => 20,
        ]);
    }

    /**
     * Admin can edit and update Perlengkapan.
     */
    public function test_admin_can_edit_and_update_perlengkapan(): void
    {
        $item = Aset::perlengkapan()->first();

        $this->actingAs($this->admin)->get(route('perlengkapan.edit', $item))->assertStatus(200);

        $payload = [
            'nama_barang' => $item->nama_barang . ' Super Premium',
            'kategori' => $item->kategori,
            'satuan' => $item->satuan,
            'minimum_stok' => 8,
            'keterangan' => 'Batas minimum dinaikkan menjadi 8',
        ];

        $response = $this->actingAs($this->admin)->put(route('perlengkapan.update', $item), $payload);
        $response->assertRedirect(route('aset-dan-perlengkapan', ['tab' => 'perlengkapan']));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('aset', [
            'id' => $item->id,
            'nama_barang' => $payload['nama_barang'],
            'minimum_stok' => 8,
        ]);
    }

    /**
     * Admin can delete a Perlengkapan.
     */
    public function test_admin_can_delete_perlengkapan(): void
    {
        $item = Aset::create([
            'kode_aset' => 'AST-DEL-01',
            'tipe' => 'perlengkapan',
            'nama_barang' => 'Barang Perlengkapan Uji Hapus',
            'kategori' => 'Kain Kafan',
            'stok' => 2,
            'minimum_stok' => 1,
            'satuan' => 'Pcs',
            'kondisi' => 'Baik',
        ]);

        $response = $this->actingAs($this->admin)->delete(route('perlengkapan.destroy', $item));
        $response->assertRedirect(route('aset-dan-perlengkapan', ['tab' => 'perlengkapan']));

        $this->assertDatabaseMissing('aset', ['id' => $item->id]);
    }

    /**
     * Stock In (Barang Masuk) automatically increments stock and saves transaction.
     */
    public function test_stock_in_increases_stock_accurately(): void
    {
        $item = Aset::perlengkapan()->first();
        $initialStock = $item->stok;
        $addQty = 15;

        $response = $this->actingAs($this->admin)->post(route('stok.transaksi', $item), [
            'jenis' => 'masuk',
            'jumlah' => $addQty,
            'tanggal' => now()->format('Y-m-d'),
            'keterangan' => 'Pengadaan donasi warga restok kain',
        ]);

        $response->assertRedirect(route('aset-dan-perlengkapan', ['tab' => 'perlengkapan']));
        $response->assertSessionHas('success');

        $this->assertEquals($initialStock + $addQty, $item->fresh()->stok);

        $this->assertDatabaseHas('transaksi_stok', [
            'aset_id' => $item->id,
            'jenis' => 'masuk',
            'jumlah' => $addQty,
            'stok_sebelum' => $initialStock,
            'stok_sesudah' => $initialStock + $addQty,
        ]);
    }

    /**
     * Stock Out (Barang Keluar) automatically decrements stock and saves transaction.
     */
    public function test_stock_out_decreases_stock_accurately(): void
    {
        $item = Aset::perlengkapan()->where('stok', '>=', 5)->first();
        $initialStock = $item->stok;
        $outQty = 2;

        $response = $this->actingAs($this->admin)->post(route('stok.transaksi', $item), [
            'jenis' => 'keluar',
            'jumlah' => $outQty,
            'tanggal' => now()->format('Y-m-d'),
            'keterangan' => 'Digunakan untuk pemulasaraan jenazah Alm. Bpk. Fulan',
        ]);

        $response->assertRedirect(route('aset-dan-perlengkapan', ['tab' => 'perlengkapan']));
        $response->assertSessionHas('success');

        $this->assertEquals($initialStock - $outQty, $item->fresh()->stok);

        $this->assertDatabaseHas('transaksi_stok', [
            'aset_id' => $item->id,
            'jenis' => 'keluar',
            'jumlah' => $outQty,
            'stok_sebelum' => $initialStock,
            'stok_sesudah' => $initialStock - $outQty,
        ]);
    }

    /**
     * Stock Out cannot exceed available stock (Constraint rule).
     */
    public function test_stock_out_cannot_exceed_available_stock(): void
    {
        $item = Aset::perlengkapan()->first();
        $initialStock = $item->stok;
        $excessiveQty = $initialStock + 10;

        $response = $this->actingAs($this->admin)->post(route('stok.transaksi', $item), [
            'jenis' => 'keluar',
            'jumlah' => $excessiveQty,
            'tanggal' => now()->format('Y-m-d'),
            'keterangan' => 'Pengeluaran melebihi sisa stok',
        ]);

        $response->assertSessionHasErrors(['jumlah']);

        // Pastikan stok di database tidak berubah sama sekali
        $this->assertEquals($initialStock, $item->fresh()->stok);
    }

    /**
     * Low stock alert is displayed when stock <= minimum_stok.
     */
    public function test_low_stock_warning_displays_when_stock_at_or_below_minimum(): void
    {
        // Kapur Barus di seeder memiliki stok 2 dan minimum_stok 5
        $lowItem = Aset::where('kode_aset', 'AST-KPR-01')->first();
        $this->assertTrue($lowItem->isLowStock());

        $response = $this->actingAs($this->admin)->get('/aset-dan-perlengkapan');
        $response->assertStatus(200);
        $response->assertSee('Peringatan: Terdapat');
        $response->assertSee('Kapur Barus');
        $response->assertSee('Menipis');
    }

    /**
     * Transaction history page is accessible with filters.
     */
    public function test_admin_can_view_and_filter_transaction_history(): void
    {
        $response = $this->actingAs($this->admin)->get(route('stok.riwayat'));
        $response->assertStatus(200);
        $response->assertSee('Riwayat Keluar');

        $responseFiltered = $this->actingAs($this->admin)->get(route('stok.riwayat', [
            'jenis' => 'masuk',
        ]));
        $responseFiltered->assertStatus(200);
    }
}
