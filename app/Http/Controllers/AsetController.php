<?php

namespace App\Http\Controllers;

use App\Models\Aset;
use App\Models\TransaksiStok;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class AsetController extends Controller
{
    /**
     * Display inventory & assets list.
     */
    public function index(Request $request): View
    {
        $activeTab = $request->get('tab', 'perlengkapan');
        $search = $request->get('search');
        $kategori = $request->get('kategori');
        $kondisi = $request->get('kondisi');
        $stokFilter = $request->get('stok_status');

        // 1. Query Aset Tetap / Peralatan
        $asetQuery = Aset::aset();
        if ($search) {
            $asetQuery->where(function ($q) use ($search) {
                $q->where('nama_barang', 'like', "%{$search}%")
                    ->orWhere('kode_aset', 'like', "%{$search}%")
                    ->orWhere('keterangan', 'like', "%{$search}%");
            });
        }
        if ($kategori) {
            $asetQuery->where('kategori', $kategori);
        }
        if ($kondisi) {
            $asetQuery->where('kondisi', $kondisi);
        }
        $daftarAset = $asetQuery->latest()->paginate(10, ['*'], 'aset_page')->withQueryString();

        // 2. Query Perlengkapan / Stok Habis Pakai
        $perlengkapanQuery = Aset::perlengkapan();
        if ($search) {
            $perlengkapanQuery->where(function ($q) use ($search) {
                $q->where('nama_barang', 'like', "%{$search}%")
                    ->orWhere('kode_aset', 'like', "%{$search}%")
                    ->orWhere('keterangan', 'like', "%{$search}%");
            });
        }
        if ($kategori) {
            $perlengkapanQuery->where('kategori', $kategori);
        }
        if ($stokFilter === 'low') {
            $perlengkapanQuery->whereColumn('stok', '<=', 'minimum_stok');
        } elseif ($stokFilter === 'aman') {
            $perlengkapanQuery->whereColumn('stok', '>', 'minimum_stok');
        }
        $daftarPerlengkapan = $perlengkapanQuery->orderByRaw('CASE WHEN stok <= minimum_stok THEN 0 ELSE 1 END')
            ->latest()
            ->paginate(10, ['*'], 'perlengkapan_page')
            ->withQueryString();

        // 3. Peringatan Stok Menipis (stok <= minimum_stok)
        $lowStockItems = Aset::perlengkapan()
            ->whereColumn('stok', '<=', 'minimum_stok')
            ->get();

        // 4. Ringkasan Statistik
        $stats = [
            'total_aset_unit' => Aset::aset()->sum('stok'),
            'total_aset_jenis' => Aset::aset()->count(),
            'total_perlengkapan_jenis' => Aset::perlengkapan()->count(),
            'total_perlengkapan_unit' => Aset::perlengkapan()->sum('stok'),
            'total_low_stock' => $lowStockItems->count(),
        ];

        // 5. Riwayat transaksi terbaru
        $recentTransactions = TransaksiStok::with(['aset', 'user'])
            ->latest('tanggal')
            ->latest('id')
            ->take(6)
            ->get();

        // 6. Daftar kategori unik untuk filter
        $kategoriAsetList = Aset::aset()->pluck('kategori')->filter()->unique()->values();
        $kategoriPerlengkapanList = Aset::perlengkapan()->pluck('kategori')->filter()->unique()->values();

        return view('aset-dan-perlengkapan.index', compact(
            'daftarAset',
            'daftarPerlengkapan',
            'lowStockItems',
            'stats',
            'recentTransactions',
            'activeTab',
            'kategoriAsetList',
            'kategoriPerlengkapanList'
        ));
    }

    // ==========================================
    // CRUD ASET TETAP (Ambulans, Keranda, Tenda, dll.)
    // ==========================================

    public function createAset(): View
    {
        return view('aset-dan-perlengkapan.create-aset');
    }

    public function storeAset(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama_barang' => 'required|string|max:255',
            'kategori' => 'required|string|max:100',
            'stok' => 'required|integer|min:0',
            'satuan' => 'nullable|string|max:50',
            'kondisi' => 'required|string|max:100',
            'keterangan' => 'nullable|string|max:1000',
        ], [
            'nama_barang.required' => 'Nama aset wajib diisi.',
            'kategori.required' => 'Kategori aset wajib diisi.',
            'stok.required' => 'Jumlah unit aset wajib diisi.',
            'kondisi.required' => 'Kondisi aset wajib dipilih.',
        ]);

        $prefix = match (strtolower($validated['kategori'])) {
            'ambulans' => 'AST-AMB',
            'keranda' => 'AST-KRD',
            'dipan pemandian' => 'AST-DPN',
            'tenda' => 'AST-TND',
            'kursi' => 'AST-KRS',
            default => 'AST-EQP',
        };

        $count = Aset::where('kode_aset', 'like', "{$prefix}-%")->count() + 1;
        $kodeAset = sprintf('%s-%02d', $prefix, $count);

        Aset::create([
            'kode_aset' => $kodeAset,
            'tipe' => 'aset',
            'nama_barang' => $validated['nama_barang'],
            'kategori' => $validated['kategori'],
            'stok' => $validated['stok'],
            'minimum_stok' => 1,
            'satuan' => $validated['satuan'] ?? 'Unit',
            'kondisi' => $validated['kondisi'],
            'keterangan' => $validated['keterangan'] ?? null,
        ]);

        return redirect()->route('aset-dan-perlengkapan', ['tab' => 'aset'])
            ->with('success', "Aset \"{$validated['nama_barang']}\" ({$kodeAset}) berhasil ditambahkan.");
    }

    public function editAset(Aset $aset): View
    {
        if ($aset->tipe !== 'aset') {
            abort(404);
        }

        return view('aset-dan-perlengkapan.edit-aset', compact('aset'));
    }

    public function updateAset(Request $request, Aset $aset): RedirectResponse
    {
        if ($aset->tipe !== 'aset') {
            abort(404);
        }

        $validated = $request->validate([
            'nama_barang' => 'required|string|max:255',
            'kategori' => 'required|string|max:100',
            'stok' => 'required|integer|min:0',
            'satuan' => 'nullable|string|max:50',
            'kondisi' => 'required|string|max:100',
            'keterangan' => 'nullable|string|max:1000',
        ], [
            'nama_barang.required' => 'Nama aset wajib diisi.',
            'kategori.required' => 'Kategori aset wajib diisi.',
            'stok.required' => 'Jumlah unit aset wajib diisi.',
            'kondisi.required' => 'Kondisi aset wajib dipilih.',
        ]);

        $aset->update([
            'nama_barang' => $validated['nama_barang'],
            'kategori' => $validated['kategori'],
            'stok' => $validated['stok'],
            'satuan' => $validated['satuan'] ?? $aset->satuan,
            'kondisi' => $validated['kondisi'],
            'keterangan' => $validated['keterangan'] ?? null,
        ]);

        return redirect()->route('aset-dan-perlengkapan', ['tab' => 'aset'])
            ->with('success', "Data aset \"{$aset->nama_barang}\" berhasil diperbarui.");
    }

    public function destroyAset(Aset $aset): RedirectResponse
    {
        if ($aset->tipe !== 'aset') {
            abort(404);
        }

        $nama = $aset->nama_barang;
        $aset->delete();

        return redirect()->route('aset-dan-perlengkapan', ['tab' => 'aset'])
            ->with('success', "Aset \"{$nama}\" berhasil dihapus.");
    }

    // ==========================================
    // CRUD PERLENGKAPAN (Kain kafan, Kapas, Kapur barus, Pewangi, dll.)
    // ==========================================

    public function createPerlengkapan(): View
    {
        return view('aset-dan-perlengkapan.create-perlengkapan');
    }

    public function storePerlengkapan(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama_barang' => 'required|string|max:255',
            'kategori' => 'required|string|max:100',
            'stok' => 'required|integer|min:0',
            'satuan' => 'required|string|max:50',
            'minimum_stok' => 'required|integer|min:0',
            'keterangan' => 'nullable|string|max:1000',
        ], [
            'nama_barang.required' => 'Nama barang perlengkapan wajib diisi.',
            'kategori.required' => 'Kategori perlengkapan wajib diisi.',
            'stok.required' => 'Jumlah stok awal wajib diisi.',
            'satuan.required' => 'Satuan barang wajib diisi.',
            'minimum_stok.required' => 'Batas minimum stok wajib diisi.',
        ]);

        $prefix = match (strtolower($validated['kategori'])) {
            'kain kafan' => 'AST-KFN',
            'pewangi & pembersih', 'pewangi' => 'AST-PWG',
            'kapas & perban', 'kapas' => 'AST-KPS',
            'perlengkapan makam', 'nisan' => 'AST-NSN',
            default => 'AST-PRL',
        };

        $count = Aset::where('kode_aset', 'like', "{$prefix}-%")->count() + 1;
        $kodeAset = sprintf('%s-%02d', $prefix, $count);

        $perlengkapan = DB::transaction(function () use ($validated, $kodeAset) {
            $item = Aset::create([
                'kode_aset' => $kodeAset,
                'tipe' => 'perlengkapan',
                'nama_barang' => $validated['nama_barang'],
                'kategori' => $validated['kategori'],
                'stok' => $validated['stok'],
                'minimum_stok' => $validated['minimum_stok'],
                'satuan' => $validated['satuan'],
                'kondisi' => 'Baik / Baru',
                'keterangan' => $validated['keterangan'] ?? null,
            ]);

            // Jika ada stok awal, catat sebagai transaksi masuk
            if ($validated['stok'] > 0) {
                TransaksiStok::create([
                    'aset_id' => $item->id,
                    'jenis' => 'masuk',
                    'jumlah' => $validated['stok'],
                    'stok_sebelum' => 0,
                    'stok_sesudah' => $validated['stok'],
                    'tanggal' => now()->format('Y-m-d'),
                    'keterangan' => 'Stok awal perlengkapan baru',
                    'user_id' => Auth::id(),
                ]);
            }

            return $item;
        });

        return redirect()->route('aset-dan-perlengkapan', ['tab' => 'perlengkapan'])
            ->with('success', "Perlengkapan \"{$perlengkapan->nama_barang}\" ({$kodeAset}) berhasil ditambahkan.");
    }

    public function editPerlengkapan(Aset $aset): View
    {
        if ($aset->tipe !== 'perlengkapan') {
            abort(404);
        }

        return view('aset-dan-perlengkapan.edit-perlengkapan', compact('aset'));
    }

    public function updatePerlengkapan(Request $request, Aset $aset): RedirectResponse
    {
        if ($aset->tipe !== 'perlengkapan') {
            abort(404);
        }

        $validated = $request->validate([
            'nama_barang' => 'required|string|max:255',
            'kategori' => 'required|string|max:100',
            'satuan' => 'required|string|max:50',
            'minimum_stok' => 'required|integer|min:0',
            'keterangan' => 'nullable|string|max:1000',
        ], [
            'nama_barang.required' => 'Nama barang perlengkapan wajib diisi.',
            'kategori.required' => 'Kategori perlengkapan wajib diisi.',
            'satuan.required' => 'Satuan barang wajib diisi.',
            'minimum_stok.required' => 'Batas minimum stok wajib diisi.',
        ]);

        $aset->update([
            'nama_barang' => $validated['nama_barang'],
            'kategori' => $validated['kategori'],
            'satuan' => $validated['satuan'],
            'minimum_stok' => $validated['minimum_stok'],
            'keterangan' => $validated['keterangan'] ?? null,
        ]);

        return redirect()->route('aset-dan-perlengkapan', ['tab' => 'perlengkapan'])
            ->with('success', "Data perlengkapan \"{$aset->nama_barang}\" berhasil diperbarui.");
    }

    public function destroyPerlengkapan(Aset $aset): RedirectResponse
    {
        if ($aset->tipe !== 'perlengkapan') {
            abort(404);
        }

        $nama = $aset->nama_barang;
        $aset->delete();

        return redirect()->route('aset-dan-perlengkapan', ['tab' => 'perlengkapan'])
            ->with('success', "Perlengkapan \"{$nama}\" berhasil dihapus.");
    }

    // ==========================================
    // TRANSAKSI STOK (BARANG MASUK & KELUAR)
    // ==========================================

    public function storeTransaksiStok(Request $request, Aset $aset): RedirectResponse
    {
        if ($aset->tipe !== 'perlengkapan') {
            return back()->withErrors(['error' => 'Transaksi stok hanya berlaku untuk barang perlengkapan.']);
        }

        $validated = $request->validate([
            'jenis' => 'required|in:masuk,keluar',
            'jumlah' => 'required|integer|min:1',
            'tanggal' => 'required|date',
            'keterangan' => 'nullable|string|max:500',
        ], [
            'jenis.required' => 'Jenis transaksi (masuk/keluar) wajib dipilih.',
            'jumlah.required' => 'Jumlah barang wajib diisi.',
            'jumlah.min' => 'Jumlah barang minimal 1.',
            'tanggal.required' => 'Tanggal transaksi wajib diisi.',
        ]);

        $jumlah = (int) $validated['jumlah'];

        // ATURAN PENTING: Jangan mengizinkan pengeluaran barang melebihi stok yang tersedia.
        if ($validated['jenis'] === 'keluar' && $jumlah > $aset->stok) {
            return back()->withErrors([
                'jumlah' => "Jumlah pengeluaran ({$jumlah} {$aset->satuan}) melebihi stok yang tersedia ({$aset->stok} {$aset->satuan}).",
            ])->withInput();
        }

        DB::transaction(function () use ($validated, $aset, $jumlah) {
            $stokSebelum = $aset->stok;
            $stokSesudah = $validated['jenis'] === 'masuk'
                ? ($stokSebelum + $jumlah)
                : ($stokSebelum - $jumlah);

            // Update stok barang secara otomatis
            $aset->update(['stok' => $stokSesudah]);

            // Catat log transaksi
            TransaksiStok::create([
                'aset_id' => $aset->id,
                'jenis' => $validated['jenis'],
                'jumlah' => $jumlah,
                'stok_sebelum' => $stokSebelum,
                'stok_sesudah' => $stokSesudah,
                'tanggal' => $validated['tanggal'],
                'keterangan' => $validated['keterangan'] ?? null,
                'user_id' => Auth::id(),
            ]);
        });

        $jenisLabel = $validated['jenis'] === 'masuk' ? 'Barang masuk' : 'Barang keluar';
        return redirect()->route('aset-dan-perlengkapan', ['tab' => 'perlengkapan'])
            ->with('success', "{$jenisLabel} sebanyak {$jumlah} {$aset->satuan} untuk \"{$aset->nama_barang}\" berhasil dicatat. Sisa stok: {$aset->fresh()->stok} {$aset->satuan}.");
    }

    public function riwayatStok(Request $request): View
    {
        $query = TransaksiStok::with(['aset', 'user']);

        if ($request->filled('aset_id')) {
            $query->where('aset_id', $request->aset_id);
        }

        if ($request->filled('jenis')) {
            $query->where('jenis', $request->jenis);
        }

        if ($request->filled('start_date')) {
            $query->whereDate('tanggal', '>=', $request->start_date);
        }

        if ($request->filled('end_date')) {
            $query->whereDate('tanggal', '<=', $request->end_date);
        }

        $transaksiList = $query->latest('tanggal')->latest('id')->paginate(15)->withQueryString();
        $perlengkapanList = Aset::perlengkapan()->orderBy('nama_barang')->get();

        return view('aset-dan-perlengkapan.riwayat', compact('transaksiList', 'perlengkapanList'));
    }
}
