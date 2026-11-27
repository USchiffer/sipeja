<?php

namespace App\Http\Controllers;

use App\Models\KasTransaksi;
use App\Models\KepalaKeluarga;
use App\Models\PembayaranIuran;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class KeuanganController extends Controller
{
    /**
     * Display financial records, transactions, KK, and iuran list.
     */
    public function index(Request $request): View
    {
        $user = Auth::user();
        $isKetuaRw = $user->isKetuaRw();
        $rwScope = $isKetuaRw ? $user->rw : $request->get('rw');

        $activeTab = $request->get('tab', 'transaksi');

        // 1. Ringkasan Kas (Pemasukan, Pengeluaran, Saldo)
        $pemasukanQuery = KasTransaksi::where('jenis', 'pemasukan');
        $pengeluaranQuery = KasTransaksi::where('jenis', 'pengeluaran');

        if ($rwScope) {
            $pemasukanQuery->where('rw', $rwScope);
            $pengeluaranQuery->where('rw', $rwScope);
        }

        $totalPemasukan = (float) $pemasukanQuery->sum('nominal');
        $totalPengeluaran = (float) $pengeluaranQuery->sum('nominal');
        $saldoKas = $totalPemasukan - $totalPengeluaran;

        // Pemasukan & Pengeluaran Bulan Ini
        $currentMonth = now()->month;
        $currentYear = now()->year;

        $pemasukanBulanIniQuery = KasTransaksi::where('jenis', 'pemasukan')
            ->whereMonth('tanggal', $currentMonth)
            ->whereYear('tanggal', $currentYear);
        $pengeluaranBulanIniQuery = KasTransaksi::where('jenis', 'pengeluaran')
            ->whereMonth('tanggal', $currentMonth)
            ->whereYear('tanggal', $currentYear);

        if ($rwScope) {
            $pemasukanBulanIniQuery->where('rw', $rwScope);
            $pengeluaranBulanIniQuery->where('rw', $rwScope);
        }

        $pemasukanBulanIni = (float) $pemasukanBulanIniQuery->sum('nominal');
        $pengeluaranBulanIni = (float) $pengeluaranBulanIniQuery->sum('nominal');

        // 2. Query Riwayat Transaksi Kas
        $transaksiQuery = KasTransaksi::with(['user', 'kepalaKeluarga']);
        if ($rwScope) {
            $transaksiQuery->where('rw', $rwScope);
        }
        if ($request->filled('jenis')) {
            $transaksiQuery->where('jenis', $request->jenis);
        }
        if ($request->filled('kategori')) {
            $transaksiQuery->where('kategori', $request->kategori);
        }
        if ($request->filled('start_date')) {
            $transaksiQuery->whereDate('tanggal', '>=', $request->start_date);
        }
        if ($request->filled('end_date')) {
            $transaksiQuery->whereDate('tanggal', '<=', $request->end_date);
        }
        if ($request->filled('search_transaksi')) {
            $s = $request->search_transaksi;
            $transaksiQuery->where(function ($q) use ($s) {
                $q->where('deskripsi', 'like', "%{$s}%")
                    ->orWhere('kode_transaksi', 'like', "%{$s}%")
                    ->orWhere('kategori', 'like', "%{$s}%");
            });
        }
        $transactions = $transaksiQuery->latest('tanggal')->latest('id')->paginate(10, ['*'], 'transaksi_page')->withQueryString();

        // 3. Query Kepala Keluarga
        $kkQuery = KepalaKeluarga::query();
        if ($rwScope) {
            $kkQuery->where('rw', $rwScope);
        }
        if ($request->filled('search_kk')) {
            $s = $request->search_kk;
            $kkQuery->where(function ($q) use ($s) {
                $q->where('nama_lengkap', 'like', "%{$s}%")
                    ->orWhere('no_kk', 'like', "%{$s}%")
                    ->orWhere('alamat', 'like', "%{$s}%");
            });
        }
        if ($request->filled('status_keaktifan')) {
            $kkQuery->where('status_keaktifan', $request->status_keaktifan);
        }
        $daftarKK = $kkQuery->orderBy('rw')->orderBy('nama_lengkap')->paginate(10, ['*'], 'kk_page')->withQueryString();

        // 4. Query Pembayaran Iuran Warga
        $iuranQuery = PembayaranIuran::with(['kepalaKeluarga', 'user']);
        if ($rwScope) {
            $iuranQuery->whereHas('kepalaKeluarga', fn($q) => $q->where('rw', $rwScope));
        }
        if ($request->filled('bulan')) {
            $iuranQuery->where('bulan', $request->bulan);
        }
        if ($request->filled('tahun')) {
            $iuranQuery->where('tahun', $request->tahun);
        }
        if ($request->filled('status_iuran')) {
            $iuranQuery->where('status', $request->status_iuran);
        }
        if ($request->filled('search_iuran')) {
            $s = $request->search_iuran;
            $iuranQuery->whereHas('kepalaKeluarga', function ($q) use ($s) {
                $q->where('nama_lengkap', 'like', "%{$s}%")
                    ->orWhere('no_kk', 'like', "%{$s}%");
            });
        }
        $daftarIuran = $iuranQuery->latest('tahun')->latest('bulan')->latest('id')->paginate(10, ['*'], 'iuran_page')->withQueryString();

        // Statistik Iuran
        $kkQueryCount = KepalaKeluarga::query();
        if ($rwScope) {
            $kkQueryCount->where('rw', $rwScope);
        }
        $totalKkCount = $kkQueryCount->count();
        $totalKkAktif = (clone $kkQueryCount)->where('status_keaktifan', 'aktif')->count();

        // Daftar KK aktif untuk dropdown tambah iuran
        $kkDropdownQuery = KepalaKeluarga::where('status_keaktifan', 'aktif');
        if ($rwScope) {
            $kkDropdownQuery->where('rw', $rwScope);
        }
        $allKkOptions = $kkDropdownQuery->orderBy('nama_lengkap')->get();

        // Kategori Transaksi
        $kategoriPemasukan = [
            'Iuran Warga',
            'Donasi',
            'Pemasukan Lainnya',
        ];

        $kategoriPengeluaran = [
            'Operasional Pengurusan Jenazah',
            'Perawatan Ambulans',
            'Pembelian Perlengkapan',
            'Pengeluaran Lainnya',
        ];

        // Daftar RW unik untuk filter
        $daftarRw = KepalaKeluarga::pluck('rw')->filter()->unique()->sort()->values();

        return view('keuangan.index', compact(
            'user',
            'isKetuaRw',
            'rwScope',
            'activeTab',
            'totalPemasukan',
            'totalPengeluaran',
            'saldoKas',
            'pemasukanBulanIni',
            'pengeluaranBulanIni',
            'transactions',
            'daftarKK',
            'daftarIuran',
            'totalKkCount',
            'totalKkAktif',
            'allKkOptions',
            'kategoriPemasukan',
            'kategoriPengeluaran',
            'daftarRw'
        ));
    }

    // ==========================================
    // TRANSAKSI KAS (PEMASUKAN & PENGELUARAN)
    // ==========================================

    public function createTransaksi(): View
    {
        $kategoriPemasukan = ['Iuran Warga', 'Donasi', 'Pemasukan Lainnya'];
        $kategoriPengeluaran = ['Operasional Pengurusan Jenazah', 'Perawatan Ambulans', 'Pembelian Perlengkapan', 'Pengeluaran Lainnya'];
        $daftarRw = KepalaKeluarga::pluck('rw')->filter()->unique()->sort()->values();

        return view('keuangan.transaksi-create', compact('kategoriPemasukan', 'kategoriPengeluaran', 'daftarRw'));
    }

    public function storeTransaksi(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'tanggal' => 'required|date',
            'jenis' => 'required|in:pemasukan,pengeluaran',
            'kategori' => 'required|string|max:100',
            'nominal' => 'required|numeric|gt:0',
            'deskripsi' => 'required|string|max:255',
            'rw' => 'nullable|string|max:10',
        ], [
            'tanggal.required' => 'Tanggal transaksi wajib diisi.',
            'jenis.required' => 'Jenis transaksi (pemasukan/pengeluaran) wajib dipilih.',
            'kategori.required' => 'Kategori transaksi wajib dipilih.',
            'nominal.required' => 'Nominal transaksi wajib diisi.',
            'nominal.gt' => 'Nominal transaksi harus berupa angka positif lebih dari 0.',
            'deskripsi.required' => 'Keterangan transaksi wajib diisi.',
        ]);

        $prefix = $validated['jenis'] === 'pemasukan' ? 'TRX-IN' : 'TRX-OUT';
        $monthYear = date('Ym', strtotime($validated['tanggal']));
        $count = KasTransaksi::where('kode_transaksi', 'like', "{$prefix}-{$monthYear}-%")->count() + 1;
        $kodeTransaksi = sprintf('%s-%s-%03d', $prefix, $monthYear, $count);

        KasTransaksi::create([
            'kode_transaksi' => $kodeTransaksi,
            'tanggal' => $validated['tanggal'],
            'jenis' => $validated['jenis'],
            'kategori' => $validated['kategori'],
            'deskripsi' => $validated['deskripsi'],
            'nominal' => $validated['nominal'],
            'rw' => $validated['rw'] ?? null,
            'user_id' => Auth::id(),
        ]);

        $jenisLabel = $validated['jenis'] === 'pemasukan' ? 'Pemasukan' : 'Pengeluaran';
        return redirect()->route('keuangan', ['tab' => 'transaksi'])
            ->with('success', "Transaksi {$jenisLabel} sebesar Rp " . number_format($validated['nominal'], 0, ',', '.') . " ({$kodeTransaksi}) berhasil dicatat.");
    }

    public function editTransaksi(KasTransaksi $transaksi): View
    {
        $kategoriPemasukan = ['Iuran Warga', 'Donasi', 'Pemasukan Lainnya'];
        $kategoriPengeluaran = ['Operasional Pengurusan Jenazah', 'Perawatan Ambulans', 'Pembelian Perlengkapan', 'Pengeluaran Lainnya'];
        $daftarRw = KepalaKeluarga::pluck('rw')->filter()->unique()->sort()->values();

        return view('keuangan.transaksi-edit', compact('transaksi', 'kategoriPemasukan', 'kategoriPengeluaran', 'daftarRw'));
    }

    public function updateTransaksi(Request $request, KasTransaksi $transaksi): RedirectResponse
    {
        $validated = $request->validate([
            'tanggal' => 'required|date',
            'jenis' => 'required|in:pemasukan,pengeluaran',
            'kategori' => 'required|string|max:100',
            'nominal' => 'required|numeric|gt:0',
            'deskripsi' => 'required|string|max:255',
            'rw' => 'nullable|string|max:10',
        ], [
            'tanggal.required' => 'Tanggal transaksi wajib diisi.',
            'jenis.required' => 'Jenis transaksi wajib dipilih.',
            'kategori.required' => 'Kategori transaksi wajib dipilih.',
            'nominal.required' => 'Nominal transaksi wajib diisi.',
            'nominal.gt' => 'Nominal transaksi harus berupa angka positif lebih dari 0.',
            'deskripsi.required' => 'Keterangan transaksi wajib diisi.',
        ]);

        $transaksi->update([
            'tanggal' => $validated['tanggal'],
            'jenis' => $validated['jenis'],
            'kategori' => $validated['kategori'],
            'deskripsi' => $validated['deskripsi'],
            'nominal' => $validated['nominal'],
            'rw' => $validated['rw'] ?? null,
        ]);

        return redirect()->route('keuangan', ['tab' => 'transaksi'])
            ->with('success', "Transaksi \"{$transaksi->kode_transaksi}\" berhasil diperbarui.");
    }

    public function destroyTransaksi(KasTransaksi $transaksi): RedirectResponse
    {
        $kode = $transaksi->kode_transaksi;
        $transaksi->delete();

        return redirect()->route('keuangan', ['tab' => 'transaksi'])
            ->with('success', "Transaksi \"{$kode}\" berhasil dihapus.");
    }

    // ==========================================
    // DATA KEPALA KELUARGA
    // ==========================================

    public function createKK(): View
    {
        return view('keuangan.kk-create');
    }

    public function storeKK(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama_lengkap' => 'required|string|max:255',
            'no_kk' => 'nullable|string|max:30',
            'alamat' => 'required|string|max:255',
            'rw' => 'required|string|max:10',
            'rt' => 'nullable|string|max:10',
            'phone' => 'nullable|string|max:30',
            'status_keaktifan' => 'required|in:aktif,tidak_aktif',
            'nominal_iuran_bulanan' => 'nullable|numeric|gt:0',
        ], [
            'nama_lengkap.required' => 'Nama Kepala Keluarga wajib diisi.',
            'alamat.required' => 'Alamat tempat tinggal wajib diisi.',
            'rw.required' => 'RW wajib diisi.',
            'status_keaktifan.required' => 'Status keaktifan wajib dipilih.',
        ]);

        KepalaKeluarga::create([
            'nama_lengkap' => $validated['nama_lengkap'],
            'no_kk' => $validated['no_kk'] ?? null,
            'alamat' => $validated['alamat'],
            'rw' => $validated['rw'],
            'rt' => $validated['rt'] ?? null,
            'phone' => $validated['phone'] ?? null,
            'status_keaktifan' => $validated['status_keaktifan'],
            'status_iuran' => 'belum_lunas',
            'nominal_iuran_bulanan' => $validated['nominal_iuran_bulanan'] ?? 20000.00,
        ]);

        return redirect()->route('keuangan', ['tab' => 'kk'])
            ->with('success', "Data Kepala Keluarga \"{$validated['nama_lengkap']}\" berhasil ditambahkan.");
    }

    public function editKK(KepalaKeluarga $kk): View
    {
        return view('keuangan.kk-edit', compact('kk'));
    }

    public function updateKK(Request $request, KepalaKeluarga $kk): RedirectResponse
    {
        $validated = $request->validate([
            'nama_lengkap' => 'required|string|max:255',
            'no_kk' => 'nullable|string|max:30',
            'alamat' => 'required|string|max:255',
            'rw' => 'required|string|max:10',
            'rt' => 'nullable|string|max:10',
            'phone' => 'nullable|string|max:30',
            'status_keaktifan' => 'required|in:aktif,tidak_aktif',
            'nominal_iuran_bulanan' => 'nullable|numeric|gt:0',
        ], [
            'nama_lengkap.required' => 'Nama Kepala Keluarga wajib diisi.',
            'alamat.required' => 'Alamat tempat tinggal wajib diisi.',
            'rw.required' => 'RW wajib diisi.',
            'status_keaktifan.required' => 'Status keaktifan wajib dipilih.',
        ]);

        $kk->update([
            'nama_lengkap' => $validated['nama_lengkap'],
            'no_kk' => $validated['no_kk'] ?? null,
            'alamat' => $validated['alamat'],
            'rw' => $validated['rw'],
            'rt' => $validated['rt'] ?? null,
            'phone' => $validated['phone'] ?? null,
            'status_keaktifan' => $validated['status_keaktifan'],
            'nominal_iuran_bulanan' => $validated['nominal_iuran_bulanan'] ?? $kk->nominal_iuran_bulanan,
        ]);

        return redirect()->route('keuangan', ['tab' => 'kk'])
            ->with('success', "Data Kepala Keluarga \"{$kk->nama_lengkap}\" berhasil diperbarui.");
    }

    public function destroyKK(KepalaKeluarga $kk): RedirectResponse
    {
        $nama = $kk->nama_lengkap;
        $kk->delete();

        return redirect()->route('keuangan', ['tab' => 'kk'])
            ->with('success', "Data Kepala Keluarga \"{$nama}\" berhasil dihapus.");
    }

    // ==========================================
    // IURAN WARGA
    // ==========================================

    public function createIuran(): View
    {
        $allKkOptions = KepalaKeluarga::where('status_keaktifan', 'aktif')->orderBy('nama_lengkap')->get();
        return view('keuangan.iuran-create', compact('allKkOptions'));
    }

    public function storeIuran(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'kepala_keluarga_id' => 'required|exists:kepala_keluarga,id',
            'bulan' => 'required|integer|between:1,12',
            'tahun' => 'required|integer|min:2020|max:2099',
            'nominal' => 'required|numeric|gt:0',
            'tanggal_bayar' => 'required|date',
            'status' => 'required|in:lunas,belum_lunas',
            'catatan' => 'nullable|string|max:500',
        ], [
            'kepala_keluarga_id.required' => 'Nama Kepala Keluarga wajib dipilih.',
            'bulan.required' => 'Bulan iuran wajib dipilih.',
            'tahun.required' => 'Tahun iuran wajib diisi.',
            'nominal.required' => 'Nominal pembayaran wajib diisi.',
            'nominal.gt' => 'Nominal pembayaran harus lebih dari 0.',
            'tanggal_bayar.required' => 'Tanggal pembayaran transaksi wajib diisi.',
            'status.required' => 'Status pembayaran wajib dipilih.',
        ]);

        // ATURAN PENTING: Satu KK tidak boleh memiliki pembayaran ganda untuk bulan dan tahun yang sama.
        $existing = PembayaranIuran::where('kepala_keluarga_id', $validated['kepala_keluarga_id'])
            ->where('bulan', $validated['bulan'])
            ->where('tahun', $validated['tahun'])
            ->first();

        if ($existing) {
            $bulanNames = [
                1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
                5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
                9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
            ];
            $namaBulan = $bulanNames[$validated['bulan']] ?? "Bulan {$validated['bulan']}";

            return back()->withErrors([
                'bulan' => "Kepala Keluarga ini sudah memiliki catatan pembayaran untuk periode {$namaBulan} {$validated['tahun']}. Pembayaran ganda tidak diperbolehkan.",
            ])->withInput();
        }

        $kk = KepalaKeluarga::findOrFail($validated['kepala_keluarga_id']);

        DB::transaction(function () use ($validated, $kk) {
            $monthYear = sprintf('%04d%02d', $validated['tahun'], $validated['bulan']);
            $count = PembayaranIuran::where('kode_pembayaran', 'like', "IUR-{$monthYear}-%")->count() + 1;
            $kodePembayaran = sprintf('IUR-%s-%03d', $monthYear, $count);

            $kasTransaksiId = null;

            // Jika status lunas, otomatis catat ke buku kas penerimaan (Pemasukan)
            if ($validated['status'] === 'lunas') {
                $bulanNames = [
                    1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
                    5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
                    9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
                ];
                $namaBulan = $bulanNames[$validated['bulan']] ?? $validated['bulan'];

                $trxCount = KasTransaksi::where('kode_transaksi', 'like', "TRX-IUR-{$monthYear}-%")->count() + 1;
                $kodeTrx = sprintf('TRX-IUR-%s-%03d', $monthYear, $trxCount);

                $trx = KasTransaksi::create([
                    'kode_transaksi' => $kodeTrx,
                    'tanggal' => $validated['tanggal_bayar'],
                    'jenis' => 'pemasukan',
                    'kategori' => 'Iuran Warga',
                    'deskripsi' => "Iuran Kematian {$namaBulan} {$validated['tahun']} - {$kk->nama_lengkap} (RW {$kk->rw})",
                    'nominal' => $validated['nominal'],
                    'rw' => $kk->rw,
                    'kepala_keluarga_id' => $kk->id,
                    'user_id' => Auth::id(),
                ]);

                $kasTransaksiId = $trx->id;
                $kk->update(['status_iuran' => 'lunas']);
            }

            PembayaranIuran::create([
                'kode_pembayaran' => $kodePembayaran,
                'kepala_keluarga_id' => $kk->id,
                'bulan' => $validated['bulan'],
                'tahun' => $validated['tahun'],
                'nominal' => $validated['nominal'],
                'tanggal_bayar' => $validated['tanggal_bayar'],
                'status' => $validated['status'],
                'catatan' => $validated['catatan'] ?? null,
                'user_id' => Auth::id(),
                'kas_transaksi_id' => $kasTransaksiId,
            ]);
        });

        return redirect()->route('keuangan', ['tab' => 'iuran'])
            ->with('success', "Pembayaran iuran untuk \"{$kk->nama_lengkap}\" berhasil dicatat.");
    }

    public function editIuran(PembayaranIuran $iuran): View
    {
        $allKkOptions = KepalaKeluarga::where('status_keaktifan', 'aktif')->orderBy('nama_lengkap')->get();
        return view('keuangan.iuran-edit', compact('iuran', 'allKkOptions'));
    }

    public function updateIuran(Request $request, PembayaranIuran $iuran): RedirectResponse
    {
        $validated = $request->validate([
            'bulan' => 'required|integer|between:1,12',
            'tahun' => 'required|integer|min:2020|max:2099',
            'nominal' => 'required|numeric|gt:0',
            'tanggal_bayar' => 'required|date',
            'status' => 'required|in:lunas,belum_lunas',
            'catatan' => 'nullable|string|max:500',
        ], [
            'bulan.required' => 'Bulan iuran wajib dipilih.',
            'tahun.required' => 'Tahun iuran wajib diisi.',
            'nominal.required' => 'Nominal pembayaran wajib diisi.',
            'nominal.gt' => 'Nominal pembayaran harus lebih dari 0.',
            'tanggal_bayar.required' => 'Tanggal pembayaran transaksi wajib diisi.',
            'status.required' => 'Status pembayaran wajib dipilih.',
        ]);

        // Cek duplicate pada KK yang sama selain record ini
        $existing = PembayaranIuran::where('kepala_keluarga_id', $iuran->kepala_keluarga_id)
            ->where('bulan', $validated['bulan'])
            ->where('tahun', $validated['tahun'])
            ->where('id', '!=', $iuran->id)
            ->first();

        if ($existing) {
            return back()->withErrors([
                'bulan' => 'Catatan iuran untuk periode tersebut sudah ada. Tidak boleh ada pembayaran ganda.',
            ])->withInput();
        }

        DB::transaction(function () use ($validated, $iuran) {
            $iuran->update([
                'bulan' => $validated['bulan'],
                'tahun' => $validated['tahun'],
                'nominal' => $validated['nominal'],
                'tanggal_bayar' => $validated['tanggal_bayar'],
                'status' => $validated['status'],
                'catatan' => $validated['catatan'] ?? null,
            ]);

            // Sinkronkan ke kas transaksi jika ada
            if ($iuran->kas_transaksi_id) {
                $trx = KasTransaksi::find($iuran->kas_transaksi_id);
                if ($trx) {
                    if ($validated['status'] === 'lunas') {
                        $trx->update([
                            'tanggal' => $validated['tanggal_bayar'],
                            'nominal' => $validated['nominal'],
                        ]);
                    } else {
                        // Jika status diubah menjadi belum lunas, hapus pencatatan pemasukan kas
                        $trx->delete();
                        $iuran->update(['kas_transaksi_id' => null]);
                    }
                }
            } elseif ($validated['status'] === 'lunas') {
                // Sebelumnya belum lunas, sekarang lunas -> buat transaksi kas
                $kk = $iuran->kepala_keluarga;
                $monthYear = sprintf('%04d%02d', $validated['tahun'], $validated['bulan']);
                $trxCount = KasTransaksi::where('kode_transaksi', 'like', "TRX-IUR-{$monthYear}-%")->count() + 1;
                $kodeTrx = sprintf('TRX-IUR-%s-%03d', $monthYear, $trxCount);

                $trx = KasTransaksi::create([
                    'kode_transaksi' => $kodeTrx,
                    'tanggal' => $validated['tanggal_bayar'],
                    'jenis' => 'pemasukan',
                    'kategori' => 'Iuran Warga',
                    'deskripsi' => "Iuran Kematian {$iuran->nama_bulan} {$validated['tahun']} - {$kk->nama_lengkap} (RW {$kk->rw})",
                    'nominal' => $validated['nominal'],
                    'rw' => $kk->rw,
                    'kepala_keluarga_id' => $kk->id,
                    'user_id' => Auth::id(),
                ]);

                $iuran->update(['kas_transaksi_id' => $trx->id]);
            }
        });

        return redirect()->route('keuangan', ['tab' => 'iuran'])
            ->with('success', "Data pembayaran iuran \"{$iuran->kode_pembayaran}\" berhasil diperbarui.");
    }

    public function destroyIuran(PembayaranIuran $iuran): RedirectResponse
    {
        $kode = $iuran->kode_pembayaran;

        DB::transaction(function () use ($iuran) {
            if ($iuran->kas_transaksi_id) {
                KasTransaksi::where('id', $iuran->kas_transaksi_id)->delete();
            }
            $iuran->delete();
        });

        return redirect()->route('keuangan', ['tab' => 'iuran'])
            ->with('success', "Catatan iuran \"{$kode}\" berhasil dihapus.");
    }
}
