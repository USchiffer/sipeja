<?php

namespace App\Http\Controllers;

use App\Models\Aset;
use App\Models\KasTransaksi;
use App\Models\KepalaKeluarga;
use App\Models\LaporanKabarDuka;
use App\Models\PembayaranIuran;
use App\Models\Penugasan;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class LaporanController extends Controller
{
    /**
     * Display reports page with filters, search, and dynamic tables.
     */
    public function index(Request $request): View
    {
        $user = Auth::user();
        $allowedJenis = $this->getAllowedReportTypes($user);

        // Tentukan jenis laporan aktif berdasarkan hak akses
        $jenis = $request->get('jenis', $allowedJenis[0]);
        if (!in_array($jenis, $allowedJenis)) {
            $jenis = $allowedJenis[0];
        }

        $reportData = $this->getReportData($jenis, $request, $user);

        return view('laporan.index', array_merge([
            'user' => $user,
            'jenis' => $jenis,
            'allowedJenis' => $allowedJenis,
            'daftarRw' => KepalaKeluarga::pluck('rw')->filter()->unique()->sort()->values(),
        ], $reportData));
    }

    /**
     * Printable HTML page view with print styling and automatic window.print().
     */
    public function cetak(Request $request): View
    {
        $user = Auth::user();
        $allowedJenis = $this->getAllowedReportTypes($user);

        $jenis = $request->get('jenis', $allowedJenis[0]);
        if (!in_array($jenis, $allowedJenis)) {
            abort(403, 'Anda tidak memiliki hak akses untuk mencetak jenis laporan ini.');
        }

        $reportData = $this->getReportData($jenis, $request, $user);

        return view('laporan.cetak', array_merge([
            'user' => $user,
            'jenis' => $jenis,
            'tanggalCetak' => now()->translatedFormat('d F Y, H:i'),
        ], $reportData));
    }

    /**
     * Export formal PDF document.
     */
    public function exportPdf(Request $request): Response
    {
        $user = Auth::user();
        $allowedJenis = $this->getAllowedReportTypes($user);

        $jenis = $request->get('jenis', $allowedJenis[0]);
        if (!in_array($jenis, $allowedJenis)) {
            abort(403, 'Anda tidak memiliki hak akses untuk mengunduh jenis laporan ini.');
        }

        $reportData = $this->getReportData($jenis, $request, $user);

        $data = array_merge([
            'user' => $user,
            'jenis' => $jenis,
            'tanggalCetak' => now()->translatedFormat('d F Y, H:i'),
        ], $reportData);

        $orientation = in_array($jenis, ['kabar-duka', 'keuangan', 'penugasan']) ? 'landscape' : 'portrait';
        $pdf = Pdf::loadView('laporan.pdf', $data)->setPaper('a4', $orientation);

        $filename = sprintf('Laporan-SIPEJA-%s-%s.pdf', strtoupper(str_replace('-', '_', $jenis)), now()->format('Ymd_His'));

        return $pdf->download($filename);
    }

    /**
     * Get allowed report types based on user role.
     */
    private function getAllowedReportTypes($user): array
    {
        if ($user->isAdmin()) {
            return ['kabar-duka', 'penugasan', 'aset-perlengkapan', 'keuangan'];
        }

        if ($user->isBendahara()) {
            return ['keuangan'];
        }

        if ($user->isKetuaRw()) {
            return ['kabar-duka', 'keuangan'];
        }

        if ($user->isPetugas()) {
            return ['penugasan'];
        }

        return ['kabar-duka'];
    }

    /**
     * Query report data from database based on type and filters.
     */
    private function getReportData(string $jenis, Request $request, $user): array
    {
        $isKetuaRw = $user->isKetuaRw();
        $rwScope = $isKetuaRw ? $user->rw : $request->get('rw');

        $startDate = $request->get('start_date');
        $endDate = $request->get('end_date');
        $search = $request->get('search');
        $status = $request->get('status');

        $data = [
            'startDate' => $startDate,
            'endDate' => $endDate,
            'search' => $search,
            'status' => $status,
            'rwScope' => $rwScope,
        ];

        switch ($jenis) {
            case 'kabar-duka':
                $query = LaporanKabarDuka::query();

                if ($rwScope) {
                    $query->where('rw', $rwScope);
                }
                if ($startDate) {
                    $query->whereDate('tanggal_wafat', '>=', $startDate);
                }
                if ($endDate) {
                    $query->whereDate('tanggal_wafat', '<=', $endDate);
                }
                if ($status) {
                    $query->where('status', $status);
                }
                if ($search) {
                    $query->where(function ($q) use ($search) {
                        $q->where('nama_jenazah', 'like', "%{$search}%")
                            ->orWhere('kode_laporan', 'like', "%{$search}%")
                            ->orWhere('alamat_duka', 'like', "%{$search}%")
                            ->orWhere('nama_pelapor', 'like', "%{$search}%");
                    });
                }

                $laporanKabarDukaList = $query->latest('tanggal_wafat')->get();
                $data['laporanKabarDukaList'] = $laporanKabarDukaList;
                $data['totalJenazah'] = $laporanKabarDukaList->count();
                $data['totalProses'] = $laporanKabarDukaList->where('status', 'proses')->count();
                $data['totalSelesai'] = $laporanKabarDukaList->where('status', 'selesai')->count();
                $data['judulLaporan'] = 'LAPORAN KABAR DUKA & PENGURUSAN JENAZAH';
                break;

            case 'penugasan':
                $query = Penugasan::with(['petugas', 'laporanKabarDuka']);

                // Petugas hanya dapat melihat penugasan miliknya
                if ($user->isPetugas()) {
                    $query->where('petugas_id', $user->id);
                }
                if ($startDate) {
                    $query->whereDate('tanggal_penugasan', '>=', $startDate);
                }
                if ($endDate) {
                    $query->whereDate('tanggal_penugasan', '<=', $endDate);
                }
                if ($status) {
                    $query->where('status', $status);
                }
                if ($search) {
                    $query->where(function ($q) use ($search) {
                        $q->where('judul_tugas', 'like', "%{$search}%")
                            ->orWhere('tim_nama', 'like', "%{$search}%")
                            ->orWhere('lokasi', 'like', "%{$search}%")
                            ->orWhere('catatan', 'like', "%{$search}%")
                            ->orWhereHas('petugas', fn($p) => $p->where('name', 'like', "%{$search}%"));
                    });
                }

                $penugasanList = $query->latest('tanggal_penugasan')->get();
                $data['penugasanList'] = $penugasanList;
                $data['totalTugas'] = $penugasanList->count();
                $data['totalTugasMenunggu'] = $penugasanList->where('status', 'menunggu')->count();
                $data['totalTugasProses'] = $penugasanList->where('status', 'proses')->count();
                $data['totalTugasSelesai'] = $penugasanList->where('status', 'selesai')->count();
                $data['judulLaporan'] = 'LAPORAN PENUGASAN TIM OPERASIONAL';
                break;

            case 'aset-perlengkapan':
                // Aset Tetap
                $asetQuery = Aset::aset();
                if ($search) {
                    $asetQuery->where(function ($q) use ($search) {
                        $q->where('nama_barang', 'like', "%{$search}%")
                            ->orWhere('kode_aset', 'like', "%{$search}%");
                    });
                }
                $asetList = $asetQuery->orderBy('kategori')->orderBy('nama_barang')->get();

                // Perlengkapan Habis Pakai
                $perlengkapanQuery = Aset::perlengkapan();
                if ($search) {
                    $perlengkapanQuery->where(function ($q) use ($search) {
                        $q->where('nama_barang', 'like', "%{$search}%")
                            ->orWhere('kode_aset', 'like', "%{$search}%");
                    });
                }
                $perlengkapanList = $perlengkapanQuery->orderBy('kategori')->orderBy('nama_barang')->get();

                // Perlengkapan Low Stock (Kritis)
                $lowStockItems = Aset::perlengkapan()->whereColumn('stok', '<=', 'minimum_stok')->get();

                $data['asetList'] = $asetList;
                $data['perlengkapanList'] = $perlengkapanList;
                $data['lowStockItems'] = $lowStockItems;
                $data['totalUnitAset'] = $asetList->sum('stok');
                $data['totalStokPerlengkapan'] = $perlengkapanList->sum('stok');
                $data['totalItemKritis'] = $lowStockItems->count();
                $data['judulLaporan'] = 'LAPORAN INVENTARIS ASET & PERLENGKAPAN';
                break;

            case 'keuangan':
                $bulan = $request->get('bulan');
                $tahun = $request->get('tahun', now()->year);

                $data['bulan'] = $bulan;
                $data['tahun'] = $tahun;

                // 1. Mutasi Kas
                $trxQuery = KasTransaksi::with(['user', 'kepalaKeluarga']);
                if ($rwScope) {
                    $trxQuery->where('rw', $rwScope);
                }
                if ($bulan) {
                    $trxQuery->whereMonth('tanggal', $bulan);
                }
                if ($tahun) {
                    $trxQuery->whereYear('tanggal', $tahun);
                }
                if ($search) {
                    $trxQuery->where(function ($q) use ($search) {
                        $q->where('deskripsi', 'like', "%{$search}%")
                            ->orWhere('kode_transaksi', 'like', "%{$search}%")
                            ->orWhere('kategori', 'like', "%{$search}%");
                    });
                }
                $transaksiList = $trxQuery->latest('tanggal')->latest('id')->get();

                // Hitung Saldo
                $totalPemasukan = (float) $transaksiList->where('jenis', 'pemasukan')->sum('nominal');
                $totalPengeluaran = (float) $transaksiList->where('jenis', 'pengeluaran')->sum('nominal');
                $saldoKas = $totalPemasukan - $totalPengeluaran;

                // 2. Rekap Pembayaran Iuran
                $iuranQuery = PembayaranIuran::with(['kepalaKeluarga', 'user']);
                if ($rwScope) {
                    $iuranQuery->whereHas('kepalaKeluarga', fn($q) => $q->where('rw', $rwScope));
                }
                if ($bulan) {
                    $iuranQuery->where('bulan', $bulan);
                }
                if ($tahun) {
                    $iuranQuery->where('tahun', $tahun);
                }
                if ($search) {
                    $iuranQuery->whereHas('kepalaKeluarga', function ($q) use ($search) {
                        $q->where('nama_lengkap', 'like', "%{$search}%")
                            ->orWhere('no_kk', 'like', "%{$search}%");
                    });
                }
                $iuranList = $iuranQuery->latest('tahun')->latest('bulan')->latest('id')->get();

                $data['transaksiList'] = $transaksiList;
                $data['iuranList'] = $iuranList;
                $data['totalPemasukan'] = $totalPemasukan;
                $data['totalPengeluaran'] = $totalPengeluaran;
                $data['saldoKas'] = $saldoKas;
                $data['totalIuranLunas'] = $iuranList->where('status', 'lunas')->sum('nominal');
                $data['totalKkBayar'] = $iuranList->where('status', 'lunas')->count();
                $data['judulLaporan'] = 'LAPORAN KEUANGAN KAS & IURAN WARGA';
                break;
        }

        return $data;
    }
}
