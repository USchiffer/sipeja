<?php

namespace Database\Seeders;

use App\Models\Aset;
use App\Models\KasTransaksi;
use App\Models\KepalaKeluarga;
use App\Models\LaporanKabarDuka;
use App\Models\PembayaranIuran;
use App\Models\Penugasan;
use App\Models\TransaksiStok;
use App\Models\User;
use Illuminate\Database\Seeder;

class OperationalSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get Petugas user (Ustadz Mansur) & Bendahara
        $petugas = User::where('role', 'petugas')->first();
        $petugasId = $petugas ? $petugas->id : 1;

        $bendahara = User::where('role', 'bendahara')->first();
        $bendaharaId = $bendahara ? $bendahara->id : 1;

        // 1. Seed Laporan Kabar Duka
        $reports = [
            [
                'kode_laporan' => 'KD-202611-001',
                'nama_jenazah' => 'H. Ahmad Fauzi (Alm)',
                'jenis_kelamin' => 'L',
                'usia' => 68,
                'tanggal_wafat' => now()->subHours(4),
                'alamat_duka' => 'Jl. Melati No. 12, RT 03/RW 03',
                'rt' => '03',
                'rw' => '03',
                'status' => 'proses',
                'tahap_pengurusan' => 'Proses Memandikan',
                'nama_pelapor' => 'Irfan Fauzi (Anak)',
                'kontak_pelapor' => '081234567001',
            ],
            [
                'kode_laporan' => 'KD-202611-002',
                'nama_jenazah' => 'Hj. Siti Rohmah (Almh)',
                'jenis_kelamin' => 'P',
                'usia' => 72,
                'tanggal_wafat' => now()->subHours(6),
                'alamat_duka' => 'Jl. Kenanga Blok C No. 8, RT 01/RW 03',
                'rt' => '01',
                'rw' => '03',
                'status' => 'proses',
                'tahap_pengurusan' => 'Proses Mengkafani',
                'nama_pelapor' => 'Bambang (Menantu)',
                'kontak_pelapor' => '081234567002',
            ],
            [
                'kode_laporan' => 'KD-202611-003',
                'nama_jenazah' => 'Bpk. Hendra Gunawan (Alm)',
                'jenis_kelamin' => 'L',
                'usia' => 59,
                'tanggal_wafat' => now()->subDays(1),
                'alamat_duka' => 'Komplek Asri Blok D No. 2, RT 02/RW 05',
                'rt' => '02',
                'rw' => '05',
                'status' => 'selesai',
                'tahap_pengurusan' => 'Pemakaman Selesai',
                'nama_pelapor' => 'Ibu Marlina (Istri)',
                'kontak_pelapor' => '081234567003',
            ],
            [
                'kode_laporan' => 'KD-202611-004',
                'nama_jenazah' => 'Ibu Nurhayati (Almh)',
                'jenis_kelamin' => 'P',
                'usia' => 64,
                'tanggal_wafat' => now()->subDays(2),
                'alamat_duka' => 'Jl. Dahlia No. 45, RT 04/RW 05',
                'rt' => '04',
                'rw' => '05',
                'status' => 'selesai',
                'tahap_pengurusan' => 'Pemakaman Selesai',
                'nama_pelapor' => 'Yusuf (Anak)',
                'kontak_pelapor' => '081234567004',
            ],
            [
                'kode_laporan' => 'KD-202611-005',
                'nama_jenazah' => 'Bpk. Suparman (Alm)',
                'jenis_kelamin' => 'L',
                'usia' => 77,
                'tanggal_wafat' => now()->subHours(1),
                'alamat_duka' => 'Jl. Mawar No. 7, RT 02/RW 03',
                'rt' => '02',
                'rw' => '03',
                'status' => 'menunggu',
                'tahap_pengurusan' => 'Laporan Baru Diterima',
                'nama_pelapor' => 'Haris (Keluarga)',
                'kontak_pelapor' => '081234567005',
            ],
        ];

        $createdReports = [];
        foreach ($reports as $r) {
            $createdReports[$r['kode_laporan']] = LaporanKabarDuka::updateOrCreate(
                ['kode_laporan' => $r['kode_laporan']],
                $r
            );
        }

        // 2. Seed Aset dan Perlengkapan
        $admin = User::where('role', 'admin')->first();
        $adminId = $admin ? $admin->id : 1;

        $assets = [
            // Perlengkapan Habis Pakai
            [
                'kode_aset' => 'AST-KFN-01',
                'tipe' => 'perlengkapan',
                'nama_barang' => 'Paket Kain Kafan Lengkap (Pria)',
                'kategori' => 'Kain Kafan',
                'stok' => 14,
                'minimum_stok' => 5,
                'satuan' => 'Paket',
                'kondisi' => 'Baik / Baru',
                'keterangan' => 'Kain mori super, kapas, minyak wangi, tali',
            ],
            [
                'kode_aset' => 'AST-KFN-02',
                'tipe' => 'perlengkapan',
                'nama_barang' => 'Paket Kain Kafan Lengkap (Wanita)',
                'kategori' => 'Kain Kafan',
                'stok' => 12,
                'minimum_stok' => 5,
                'satuan' => 'Paket',
                'kondisi' => 'Baik / Baru',
                'keterangan' => 'Kain mori 5 lapis, kerudung, gamis, cawat',
            ],
            [
                'kode_aset' => 'AST-KPR-01',
                'tipe' => 'perlengkapan',
                'nama_barang' => 'Kapur Barus & Sabun Bidara',
                'kategori' => 'Pewangi & Pembersih',
                'stok' => 2, // Hampir habis! (< min 5)
                'minimum_stok' => 5,
                'satuan' => 'Pak',
                'kondisi' => 'Baik',
                'keterangan' => 'Stok menipis, segera lakukan restock pembelian',
            ],
            [
                'kode_aset' => 'AST-KPS-01',
                'tipe' => 'perlengkapan',
                'nama_barang' => 'Kapas Medis Pemulasaraan Jenazah',
                'kategori' => 'Kapas & Perban',
                'stok' => 8,
                'minimum_stok' => 4,
                'satuan' => 'Roll',
                'kondisi' => 'Baik / Baru',
                'keterangan' => 'Kapas gulung medis 500 gram steril',
            ],
            [
                'kode_aset' => 'AST-PWG-01',
                'tipe' => 'perlengkapan',
                'nama_barang' => 'Minyak Wangi Non-Alkohol & Cendana',
                'kategori' => 'Pewangi & Pembersih',
                'stok' => 6,
                'minimum_stok' => 3,
                'satuan' => 'Botol',
                'kondisi' => 'Baik / Baru',
                'keterangan' => 'Minyak wangi murni untuk fardhu kifayah',
            ],
            [
                'kode_aset' => 'AST-NSN-01',
                'tipe' => 'perlengkapan',
                'nama_barang' => 'Papan Nisan Kayu Sementara',
                'kategori' => 'Perlengkapan Makam',
                'stok' => 3, // Hampir habis! (< min 5)
                'minimum_stok' => 5,
                'satuan' => 'Unit',
                'kondisi' => 'Baik',
                'keterangan' => 'Kayu jati putih siap pahat nama',
            ],

            // Aset Tetap / Peralatan
            [
                'kode_aset' => 'AST-AMB-01',
                'tipe' => 'aset',
                'nama_barang' => 'Mobil Jenazah / Ambulans SIPEJA',
                'kategori' => 'Ambulans',
                'stok' => 2,
                'minimum_stok' => 1,
                'satuan' => 'Unit',
                'kondisi' => 'Baik',
                'keterangan' => 'Nomor Polisi B 1234 SJP & B 5678 SJP, siap operasi',
            ],
            [
                'kode_aset' => 'AST-KRD-01',
                'tipe' => 'aset',
                'nama_barang' => 'Keranda Jenazah Stainless Steel',
                'kategori' => 'Keranda',
                'stok' => 2,
                'minimum_stok' => 1,
                'satuan' => 'Unit',
                'kondisi' => 'Baik',
                'keterangan' => 'Bahan stainless steel lengkap kain penutup hijau bordir kaligrafi',
            ],
            [
                'kode_aset' => 'AST-DPN-01',
                'tipe' => 'aset',
                'nama_barang' => 'Dipan Pemandian Jenazah Stainless',
                'kategori' => 'Dipan Pemandian',
                'stok' => 2,
                'minimum_stok' => 1,
                'satuan' => 'Unit',
                'kondisi' => 'Baik',
                'keterangan' => 'Dipan pemandian beroda dengan selang pembuangan air dan bantalan kepala',
            ],
            [
                'kode_aset' => 'AST-TND-01',
                'tipe' => 'aset',
                'nama_barang' => 'Tenda Duka Lipat Ukuran 3x6 M',
                'kategori' => 'Tenda',
                'stok' => 4,
                'minimum_stok' => 2,
                'satuan' => 'Set',
                'kondisi' => 'Baik',
                'keterangan' => 'Tenda lipat rangka besi lengkap penutup samping',
            ],
            [
                'kode_aset' => 'AST-KRS-01',
                'tipe' => 'aset',
                'nama_barang' => 'Kursi Lipat Tamu Duka (Chitose)',
                'kategori' => 'Kursi',
                'stok' => 100,
                'minimum_stok' => 20,
                'satuan' => 'Unit',
                'kondisi' => 'Baik',
                'keterangan' => 'Kursi lipat besi pipa chrome kuat dan rapi',
            ],
        ];

        foreach ($assets as $a) {
            $createdAset = Aset::updateOrCreate(['kode_aset' => $a['kode_aset']], $a);

            // Seed initial transaksi stok jika tipe perlengkapan dan belum ada transaksi
            if ($a['tipe'] === 'perlengkapan' && $createdAset->transaksiStok()->count() === 0) {
                TransaksiStok::create([
                    'aset_id' => $createdAset->id,
                    'jenis' => 'masuk',
                    'jumlah' => $a['stok'],
                    'stok_sebelum' => 0,
                    'stok_sesudah' => $a['stok'],
                    'tanggal' => now()->subDays(7),
                    'keterangan' => 'Stok awal sistem SIPEJA',
                    'user_id' => $adminId,
                ]);
            }
        }

        // 3. Seed Penugasan Petugas
        $tasks = [
            [
                'laporan_kabar_duka_id' => $createdReports['KD-202611-001']->id ?? null,
                'petugas_id' => $petugasId,
                'judul_tugas' => 'Fardhu Kifayah Jenazah H. Ahmad Fauzi (Alm)',
                'tim_nama' => 'Tim Fardhu Kifayah Putra',
                'lokasi' => 'Jl. Melati No. 12, RW 03',
                'status' => 'proses',
                'tanggal_penugasan' => now()->subHours(3),
                'catatan' => 'Pemandian, pengkafanan, dan persiapan shalat jenazah',
            ],
            [
                'laporan_kabar_duka_id' => $createdReports['KD-202611-002']->id ?? null,
                'petugas_id' => $petugasId,
                'judul_tugas' => 'Koordinasi Perlengkapan Kain Kafan Hj. Siti Rohmah',
                'tim_nama' => 'Tim Fardhu Kifayah Putri',
                'lokasi' => 'Jl. Kenanga Blok C No. 8, RW 03',
                'status' => 'proses',
                'tanggal_penugasan' => now()->subHours(5),
                'catatan' => 'Mengantarkan paket kain kafan wanita dan mendampingi pemulasaraan',
            ],
            [
                'laporan_kabar_duka_id' => $createdReports['KD-202611-005']->id ?? null,
                'petugas_id' => $petugasId,
                'judul_tugas' => 'Verifikasi Lapangan Laporan Jenazah Bpk. Suparman',
                'tim_nama' => 'Tim Respon Cepat',
                'lokasi' => 'Jl. Mawar No. 7, RW 03',
                'status' => 'menunggu',
                'tanggal_penugasan' => now()->subMinutes(45),
                'catatan' => 'Laporan baru masuk, konfirmasi pihak keluarga dan dokter',
            ],
            [
                'laporan_kabar_duka_id' => $createdReports['KD-202611-003']->id ?? null,
                'petugas_id' => $petugasId,
                'judul_tugas' => 'Pemakaman Bpk. Hendra Gunawan (Alm)',
                'tim_nama' => 'Tim Pemakaman & Transportasi',
                'lokasi' => 'TPU As-Salam Kavling 14',
                'status' => 'selesai',
                'tanggal_penugasan' => now()->subDays(1),
                'catatan' => 'Pemakaman selesai dengan lancar dan tertib',
            ],
        ];

        foreach ($tasks as $t) {
            Penugasan::updateOrCreate(
                [
                    'judul_tugas' => $t['judul_tugas'],
                    'petugas_id' => $t['petugas_id'],
                ],
                $t
            );
        }

        // 4. Seed Kepala Keluarga (Data Iuran)
        $families = [
            // Warga RW 03
            ['no_kk' => '3271012345001', 'nama_lengkap' => 'Bpk. Ahmad Fauzi', 'alamat' => 'Jl. Melati No. 12', 'rt' => '03', 'rw' => '03', 'status_keaktifan' => 'aktif', 'status_iuran' => 'lunas', 'nominal_iuran_bulanan' => 20000.00, 'phone' => '0812001'],
            ['no_kk' => '3271012345002', 'nama_lengkap' => 'Bpk. Bambang Supeno', 'alamat' => 'Jl. Kenanga Blok C No. 8', 'rt' => '01', 'rw' => '03', 'status_keaktifan' => 'aktif', 'status_iuran' => 'lunas', 'nominal_iuran_bulanan' => 20000.00, 'phone' => '0812002'],
            ['no_kk' => '3271012345003', 'nama_lengkap' => 'Bpk. Gunawan Wibisono', 'alamat' => 'Jl. Melati No. 25', 'rt' => '02', 'rw' => '03', 'status_keaktifan' => 'aktif', 'status_iuran' => 'lunas', 'nominal_iuran_bulanan' => 20000.00, 'phone' => '0812003'],
            ['no_kk' => '3271012345004', 'nama_lengkap' => 'Bpk. Joko Susilo', 'alamat' => 'Jl. Mawar No. 4', 'rt' => '02', 'rw' => '03', 'status_keaktifan' => 'aktif', 'status_iuran' => 'belum_lunas', 'nominal_iuran_bulanan' => 20000.00, 'phone' => '0812004'],
            ['no_kk' => '3271012345005', 'nama_lengkap' => 'Bpk. Ridwan Kamil', 'alamat' => 'Jl. Flamboyan No. 10', 'rt' => '03', 'rw' => '03', 'status_keaktifan' => 'tidak_aktif', 'status_iuran' => 'belum_lunas', 'nominal_iuran_bulanan' => 20000.00, 'phone' => '0812005'],
            ['no_kk' => '3271012345006', 'nama_lengkap' => 'Bpk. Hendra Wijaya', 'alamat' => 'Jl. Mawar No. 18', 'rt' => '01', 'rw' => '03', 'status_keaktifan' => 'aktif', 'status_iuran' => 'lunas', 'nominal_iuran_bulanan' => 20000.00, 'phone' => '0812006'],
            ['no_kk' => '3271012345007', 'nama_lengkap' => 'Bpk. Subagio', 'alamat' => 'Jl. Anggrek No. 3', 'rt' => '04', 'rw' => '03', 'status_keaktifan' => 'aktif', 'status_iuran' => 'lunas', 'nominal_iuran_bulanan' => 20000.00, 'phone' => '0812007'],

            // Warga RW 05
            ['no_kk' => '3271012345008', 'nama_lengkap' => 'Bpk. Hendra Gunawan', 'alamat' => 'Komplek Asri Blok D No. 2', 'rt' => '02', 'rw' => '05', 'status_keaktifan' => 'aktif', 'status_iuran' => 'lunas', 'nominal_iuran_bulanan' => 20000.00, 'phone' => '0812008'],
            ['no_kk' => '3271012345009', 'nama_lengkap' => 'Bpk. Rohimin', 'alamat' => 'Jl. Dahlia No. 11', 'rt' => '01', 'rw' => '05', 'status_keaktifan' => 'aktif', 'status_iuran' => 'lunas', 'nominal_iuran_bulanan' => 20000.00, 'phone' => '0812009'],
            ['no_kk' => '3271012345010', 'nama_lengkap' => 'Bpk. Tatang Sutarman', 'alamat' => 'Jl. Dahlia No. 40', 'rt' => '03', 'rw' => '05', 'status_keaktifan' => 'aktif', 'status_iuran' => 'belum_lunas', 'nominal_iuran_bulanan' => 20000.00, 'phone' => '0812010'],
            ['no_kk' => '3271012345011', 'nama_lengkap' => 'Bpk. Dedi Mulyadi', 'alamat' => 'Komplek Asri Blok A No. 5', 'rt' => '04', 'rw' => '05', 'status_keaktifan' => 'aktif', 'status_iuran' => 'lunas', 'nominal_iuran_bulanan' => 20000.00, 'phone' => '0812011'],
        ];

        $createdKK = [];
        foreach ($families as $f) {
            $createdKK[$f['no_kk']] = KepalaKeluarga::updateOrCreate(['no_kk' => $f['no_kk']], $f);
        }

        // Seed Pembayaran Iuran
        $samplePayments = [
            [
                'kode_pembayaran' => 'IUR-202611-001',
                'kepala_keluarga_id' => $createdKK['3271012345001']->id ?? null,
                'bulan' => 11,
                'tahun' => 2026,
                'nominal' => 20000.00,
                'tanggal_bayar' => now()->format('Y-m-d'),
                'status' => 'lunas',
                'catatan' => 'Iuran kematian bulan November 2026 (Tunai)',
                'user_id' => $bendaharaId,
            ],
            [
                'kode_pembayaran' => 'IUR-202611-002',
                'kepala_keluarga_id' => $createdKK['3271012345002']->id ?? null,
                'bulan' => 11,
                'tahun' => 2026,
                'nominal' => 20000.00,
                'tanggal_bayar' => now()->format('Y-m-d'),
                'status' => 'lunas',
                'catatan' => 'Iuran kematian bulan November 2026 (Tunai)',
                'user_id' => $bendaharaId,
            ],
            [
                'kode_pembayaran' => 'IUR-202611-003',
                'kepala_keluarga_id' => $createdKK['3271012345008']->id ?? null,
                'bulan' => 11,
                'tahun' => 2026,
                'nominal' => 20000.00,
                'tanggal_bayar' => now()->subDay()->format('Y-m-d'),
                'status' => 'lunas',
                'catatan' => 'Iuran kematian bulan November 2026 RW 05',
                'user_id' => $bendaharaId,
            ],
        ];

        foreach ($samplePayments as $pay) {
            if ($pay['kepala_keluarga_id']) {
                PembayaranIuran::updateOrCreate(
                    [
                        'kepala_keluarga_id' => $pay['kepala_keluarga_id'],
                        'bulan' => $pay['bulan'],
                        'tahun' => $pay['tahun'],
                    ],
                    $pay
                );
            }
        }

        // 5. Seed Kas & Transaksi
        $transactions = [
            [
                'kode_transaksi' => 'TRX-202611-001',
                'tanggal' => now()->format('Y-m-d'),
                'jenis' => 'pemasukan',
                'kategori' => 'Iuran Warga',
                'deskripsi' => 'Penerimaan Iuran Kematian Warga RW 03 (5 KK)',
                'nominal' => 125000.00,
                'rw' => '03',
                'user_id' => $bendaharaId,
            ],
            [
                'kode_transaksi' => 'TRX-202611-002',
                'tanggal' => now()->format('Y-m-d'),
                'jenis' => 'pemasukan',
                'kategori' => 'Infaq Jenazah',
                'deskripsi' => 'Infaq Sukarela Keluarga Alm. H. Ahmad Fauzi (RW 03)',
                'nominal' => 1000000.00,
                'rw' => '03',
                'user_id' => $bendaharaId,
            ],
            [
                'kode_transaksi' => 'TRX-202611-003',
                'tanggal' => now()->subDays(1)->format('Y-m-d'),
                'jenis' => 'pemasukan',
                'kategori' => 'Iuran Warga',
                'deskripsi' => 'Penerimaan Iuran Kematian Warga RW 05 (10 KK)',
                'nominal' => 250000.00,
                'rw' => '05',
                'user_id' => $bendaharaId,
            ],
            [
                'kode_transaksi' => 'TRX-202611-004',
                'tanggal' => now()->subDays(1)->format('Y-m-d'),
                'jenis' => 'pengeluaran',
                'kategori' => 'Operasional Ambulans',
                'deskripsi' => 'Pengisian BBM & Tol Ambulans Jenazah',
                'nominal' => 250000.00,
                'rw' => null, // Biaya terpusat
                'user_id' => $bendaharaId,
            ],
            [
                'kode_transaksi' => 'TRX-202611-005',
                'tanggal' => now()->subDays(2)->format('Y-m-d'),
                'jenis' => 'pengeluaran',
                'kategori' => 'Pembelian Perlengkapan',
                'deskripsi' => 'Pembelian Restok 5 Gulung Kain Mori Putih Super',
                'nominal' => 750000.00,
                'rw' => null,
                'user_id' => $bendaharaId,
            ],
            [
                'kode_transaksi' => 'TRX-202611-006',
                'tanggal' => now()->subDays(3)->format('Y-m-d'),
                'jenis' => 'pemasukan',
                'kategori' => 'Infaq Donatur',
                'deskripsi' => 'Donasi Kas Kematian dari Hamba Allah',
                'nominal' => 5000000.00,
                'rw' => null,
                'user_id' => $bendaharaId,
            ],
        ];

        foreach ($transactions as $tx) {
            KasTransaksi::updateOrCreate(['kode_transaksi' => $tx['kode_transaksi']], $tx);
        }
    }
}
