<?php

namespace App\Http\Controllers;

use App\Models\LaporanKabarDuka;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class KabarDukaController extends Controller
{
    /**
     * Display a listing of kabar duka reports with search & filters.
     */
    public function index(Request $request): View
    {
        $user = Auth::user();
        $query = LaporanKabarDuka::with('penugasan');

        // Security check: Ketua RW only views their assigned RW
        if ($user->isKetuaRw()) {
            $query->where('rw', $user->rw);
        } elseif ($rwFilter = $request->input('rw')) {
            $query->where('rw', $rwFilter);
        }

        // Search by citizen name or registration code
        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('nama_jenazah', 'like', "%{$search}%")
                  ->orWhere('kode_laporan', 'like', "%{$search}%")
                  ->orWhere('alamat_duka', 'like', "%{$search}%");
            });
        }

        // Filter by date
        if ($date = $request->input('date')) {
            $query->whereDate('tanggal_wafat', $date);
        }

        // Filter by status
        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }

        $reports = $query->latest('tanggal_wafat')
                         ->latest('id')
                         ->paginate(10)
                         ->withQueryString();

        $rwList = LaporanKabarDuka::select('rw')->distinct()->orderBy('rw')->pluck('rw');

        return view('laporan-kabar-duka.index', compact('reports', 'user', 'rwList'));
    }

    /**
     * Show the form for creating a new report.
     */
    public function create(): View
    {
        // Admin & Ketua RW can create
        if (!Auth::user()->isAdmin() && !Auth::user()->isKetuaRw()) {
            abort(403, 'Hanya Administrator dan Ketua RW yang berwenang menambahkan laporan kabar duka.');
        }

        return view('laporan-kabar-duka.create');
    }

    /**
     * Store a newly created report in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        if (!Auth::user()->isAdmin() && !Auth::user()->isKetuaRw()) {
            abort(403, 'Akses ditolak.');
        }

        // Jika pelapor adalah Ketua RW, kunci RW ke wilayah kewenangannya
        if (Auth::user()->isKetuaRw()) {
            $request->merge(['rw' => Auth::user()->rw]);
        }

        $validated = $request->validate([
            'nama_jenazah' => ['required', 'string', 'max:255'],
            'jenis_kelamin' => ['required', 'in:L,P'],
            'usia' => ['nullable', 'integer', 'min:0', 'max:150'],
            'alamat_duka' => ['required', 'string'],
            'rt' => ['nullable', 'string', 'max:10'],
            'rw' => ['required', 'string', 'max:10'],
            'tanggal_wafat' => ['required', 'date'],
            'nama_pelapor' => ['required', 'string', 'max:255'],
            'kontak_pelapor' => ['required', 'string', 'max:50'],
            'keterangan' => ['nullable', 'string'],
        ], [
            'nama_jenazah.required' => 'Nama warga yang meninggal wajib diisi.',
            'jenis_kelamin.required' => 'Jenis kelamin wajib dipilih.',
            'alamat_duka.required' => 'Alamat duka wajib diisi.',
            'rw.required' => 'Nomor RW wajib diisi.',
            'tanggal_wafat.required' => 'Tanggal & waktu meninggal wajib diisi.',
            'nama_pelapor.required' => 'Nama keluarga yang dapat dihubungi wajib diisi.',
            'kontak_pelapor.required' => 'Nomor telepon keluarga wajib diisi.',
        ]);

        // Auto generate unique kode_laporan
        $prefix = 'KD-' . date('Ym') . '-';
        $latest = LaporanKabarDuka::where('kode_laporan', 'like', "{$prefix}%")
            ->orderBy('id', 'desc')
            ->first();

        $nextNumber = 1;
        if ($latest && preg_match('/-(\d+)$/', $latest->kode_laporan, $matches)) {
            $nextNumber = (int) $matches[1] + 1;
        }
        $validated['kode_laporan'] = $prefix . str_pad($nextNumber, 3, '0', STR_PAD_LEFT);
        $validated['status'] = 'menunggu';
        $validated['tahap_pengurusan'] = 'Laporan Diterima';

        $report = LaporanKabarDuka::create($validated);

        return redirect()->route('laporan-kabar-duka.show', $report)->with(
            'success',
            'Laporan kabar duka atas nama ' . $report->nama_jenazah . ' berhasil ditambahkan dengan nomor ' . $report->kode_laporan . '.'
        );
    }

    /**
     * Display the specified report details.
     */
    public function show(LaporanKabarDuka $laporan_kabar_duka): View
    {
        $user = Auth::user();

        // Security check: Ketua RW only views their assigned RW
        if ($user->isKetuaRw() && $laporan_kabar_duka->rw !== $user->rw) {
            abort(403, 'Akses ditolak: Anda tidak memiliki wewenang untuk melihat data laporan di luar wilayah RW ' . $user->rw . '.');
        }

        $laporan_kabar_duka->load(['penugasan.petugas', 'penugasan.riwayat.user']);

        // List petugas for quick assignment by Admin
        $petugasList = User::whereIn('role', ['petugas', 'admin'])
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('laporan-kabar-duka.show', [
            'laporan' => $laporan_kabar_duka,
            'user' => $user,
            'petugasList' => $petugasList,
        ]);
    }

    /**
     * Show the form for editing the specified report.
     */
    public function edit(LaporanKabarDuka $laporan_kabar_duka): View
    {
        if (!Auth::user()->isAdmin()) {
            abort(403, 'Hanya Administrator yang berwenang mengubah data laporan kabar duka.');
        }

        return view('laporan-kabar-duka.edit', [
            'laporan' => $laporan_kabar_duka,
        ]);
    }

    /**
     * Update the specified report in storage.
     */
    public function update(Request $request, LaporanKabarDuka $laporan_kabar_duka): RedirectResponse
    {
        if (!Auth::user()->isAdmin()) {
            abort(403, 'Akses ditolak.');
        }

        $validated = $request->validate([
            'nama_jenazah' => ['required', 'string', 'max:255'],
            'jenis_kelamin' => ['required', 'in:L,P'],
            'usia' => ['nullable', 'integer', 'min:0', 'max:150'],
            'alamat_duka' => ['required', 'string'],
            'rt' => ['nullable', 'string', 'max:10'],
            'rw' => ['required', 'string', 'max:10'],
            'tanggal_wafat' => ['required', 'date'],
            'status' => ['required', 'in:menunggu,proses,selesai'],
            'tahap_pengurusan' => ['required', 'string', 'max:100'],
            'nama_pelapor' => ['required', 'string', 'max:255'],
            'kontak_pelapor' => ['required', 'string', 'max:50'],
            'keterangan' => ['nullable', 'string'],
        ], [
            'nama_jenazah.required' => 'Nama warga yang meninggal wajib diisi.',
            'jenis_kelamin.required' => 'Jenis kelamin wajib dipilih.',
            'alamat_duka.required' => 'Alamat duka wajib diisi.',
            'rw.required' => 'Nomor RW wajib diisi.',
            'tanggal_wafat.required' => 'Tanggal & waktu meninggal wajib diisi.',
            'nama_pelapor.required' => 'Nama keluarga yang dapat dihubungi wajib diisi.',
            'kontak_pelapor.required' => 'Nomor telepon keluarga wajib diisi.',
        ]);

        $laporan_kabar_duka->update($validated);

        return redirect()->route('laporan-kabar-duka.show', $laporan_kabar_duka)->with(
            'success',
            'Data laporan kabar duka ' . $laporan_kabar_duka->kode_laporan . ' berhasil diperbarui.'
        );
    }

    /**
     * Remove the specified report from storage.
     */
    public function destroy(LaporanKabarDuka $laporan_kabar_duka): RedirectResponse
    {
        if (!Auth::user()->isAdmin()) {
            abort(403, 'Hanya Administrator yang berwenang menghapus laporan kabar duka.');
        }

        $kode = $laporan_kabar_duka->kode_laporan;
        $nama = $laporan_kabar_duka->nama_jenazah;

        $laporan_kabar_duka->delete();

        return redirect()->route('laporan-kabar-duka.index')->with(
            'success',
            'Laporan kabar duka ' . $kode . ' (' . $nama . ') berhasil dihapus.'
        );
    }
}
