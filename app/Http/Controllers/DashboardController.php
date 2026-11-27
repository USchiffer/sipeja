<?php

namespace App\Http\Controllers;

use App\Models\Aset;
use App\Models\KasTransaksi;
use App\Models\KepalaKeluarga;
use App\Models\LaporanKabarDuka;
use App\Models\Penugasan;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Display the role-tailored dashboard with live MySQL database statistics.
     */
    public function index(): View
    {
        $user = Auth::user();

        // 1. Data khusus Admin
        if ($user->isAdmin()) {
            $totalLaporan = LaporanKabarDuka::count();
            $pengurusanBerlangsung = LaporanKabarDuka::where('status', 'proses')->count();
            $pengurusanSelesai = LaporanKabarDuka::where('status', 'selesai')->count();
            $totalAset = Aset::aset()->count();
            $totalStokPerlengkapan = (int) Aset::perlengkapan()->sum('stok');

            $totalPemasukan = (float) KasTransaksi::where('jenis', 'pemasukan')->sum('nominal');
            $totalPengeluaran = (float) KasTransaksi::where('jenis', 'pengeluaran')->sum('nominal');
            $saldoKas = $totalPemasukan - $totalPengeluaran;

            $laporanTerbaru = LaporanKabarDuka::latest()->take(5)->get();
            $penugasanTerbaru = Penugasan::with('petugas', 'laporanKabarDuka')->latest()->take(5)->get();
            $stokMenipis = Aset::perlengkapan()->whereColumn('stok', '<=', 'minimum_stok')->orderBy('stok', 'asc')->get();

            return view('dashboard.index', compact(
                'user',
                'totalLaporan',
                'pengurusanBerlangsung',
                'pengurusanSelesai',
                'totalAset',
                'totalStokPerlengkapan',
                'totalPemasukan',
                'totalPengeluaran',
                'saldoKas',
                'laporanTerbaru',
                'penugasanTerbaru',
                'stokMenipis'
            ));
        }

        // 2. Data khusus Bendahara
        if ($user->isBendahara()) {
            $totalPemasukan = (float) KasTransaksi::where('jenis', 'pemasukan')->sum('nominal');
            $totalPengeluaran = (float) KasTransaksi::where('jenis', 'pengeluaran')->sum('nominal');
            $saldoKas = $totalPemasukan - $totalPengeluaran;

            $kkSudahBayar = KepalaKeluarga::where('status_iuran', 'lunas')->count();
            $kkBelumBayar = KepalaKeluarga::where('status_iuran', 'belum_lunas')->count();
            $totalKk = $kkSudahBayar + $kkBelumBayar;

            $transaksiTerbaru = KasTransaksi::with('user')
                ->latest('tanggal')
                ->latest('id')
                ->take(6)
                ->get();

            return view('dashboard.index', compact(
                'user',
                'totalPemasukan',
                'totalPengeluaran',
                'saldoKas',
                'kkSudahBayar',
                'kkBelumBayar',
                'totalKk',
                'transaksiTerbaru'
            ));
        }

        // 3. Data khusus Petugas
        if ($user->isPetugas()) {
            $totalTugas = Penugasan::where('petugas_id', $user->id)->count();
            $tugasMenunggu = Penugasan::where('petugas_id', $user->id)->where('status', 'menunggu')->count();
            $tugasProses = Penugasan::where('petugas_id', $user->id)->where('status', 'proses')->count();
            $tugasSelesai = Penugasan::where('petugas_id', $user->id)->where('status', 'selesai')->count();

            $tugasTerbaru = Penugasan::with('laporanKabarDuka')
                ->where('petugas_id', $user->id)
                ->latest('tanggal_penugasan')
                ->latest('id')
                ->take(5)
                ->get();

            return view('dashboard.index', compact(
                'user',
                'totalTugas',
                'tugasMenunggu',
                'tugasProses',
                'tugasSelesai',
                'tugasTerbaru'
            ));
        }

        // 4. Data khusus Ketua RW (Terisolasi per RW)
        if ($user->isKetuaRw()) {
            $rw = $user->rw;

            $totalLaporan = LaporanKabarDuka::where('rw', $rw)->count();
            $pengurusanBerlangsung = LaporanKabarDuka::where('rw', $rw)->where('status', 'proses')->count();
            $pengurusanSelesai = LaporanKabarDuka::where('rw', $rw)->where('status', 'selesai')->count();

            $pemasukanRw = (float) KasTransaksi::where('rw', $rw)->where('jenis', 'pemasukan')->sum('nominal');
            $pengeluaranRw = (float) KasTransaksi::where('rw', $rw)->where('jenis', 'pengeluaran')->sum('nominal');
            $saldoRw = $pemasukanRw - $pengeluaranRw;

            $kkSudahBayarRw = KepalaKeluarga::where('rw', $rw)->where('status_iuran', 'lunas')->count();
            $kkBelumBayarRw = KepalaKeluarga::where('rw', $rw)->where('status_iuran', 'belum_lunas')->count();

            $laporanTerbaru = LaporanKabarDuka::where('rw', $rw)->latest()->take(5)->get();

            return view('dashboard.index', compact(
                'user',
                'rw',
                'totalLaporan',
                'pengurusanBerlangsung',
                'pengurusanSelesai',
                'pemasukanRw',
                'pengeluaranRw',
                'saldoRw',
                'kkSudahBayarRw',
                'kkBelumBayarRw',
                'laporanTerbaru'
            ));
        }

        return view('dashboard.index', compact('user'));
    }
}
