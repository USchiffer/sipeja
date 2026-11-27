<?php

namespace App\Http\Controllers;

use App\Models\LaporanKabarDuka;
use App\Models\Penugasan;
use App\Models\RiwayatPenugasan;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class PenugasanController extends Controller
{
    /**
     * Display a listing of task assignments.
     */
    public function index(Request $request): View
    {
        $user = Auth::user();
        $query = Penugasan::with(['petugas', 'laporanKabarDuka', 'riwayat']);

        // Petugas only sees tasks assigned to them
        if ($user->isPetugas()) {
            $query->where('petugas_id', $user->id);
        }

        // Filter by status (menunggu, proses, selesai)
        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }

        // Filter by officer (Admin only)
        if ($user->isAdmin() && $petugasId = $request->input('petugas_id')) {
            $query->where('petugas_id', $petugasId);
        }

        // Search by task title or deceased name
        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('judul_tugas', 'like', "%{$search}%")
                  ->orWhere('tim_nama', 'like', "%{$search}%")
                  ->orWhere('nama_sopir', 'like', "%{$search}%")
                  ->orWhereHas('laporanKabarDuka', function ($ql) use ($search) {
                      $ql->where('nama_jenazah', 'like', "%{$search}%")
                         ->orWhere('kode_laporan', 'like', "%{$search}%");
                  });
            });
        }

        $tasks = $query->latest('tanggal_penugasan')
                       ->latest('id')
                       ->paginate(10)
                       ->withQueryString();

        $petugasList = User::whereIn('role', ['petugas', 'admin'])
                           ->where('is_active', true)
                           ->orderBy('name')
                           ->get();

        return view('penugasan.index', compact('tasks', 'user', 'petugasList'));
    }

    /**
     * Show the form for creating a new task assignment (Admin only).
     */
    public function create(Request $request): View
    {
        if (!Auth::user()->isAdmin()) {
            abort(403, 'Hanya Administrator yang berwenang membuat penugasan tim.');
        }

        // Available active reports
        $laporanList = LaporanKabarDuka::orderByRaw("FIELD(status, 'menunggu', 'proses', 'selesai')")
            ->latest('tanggal_wafat')
            ->get();

        // Selected report if referred from detail page
        $selectedLaporan = null;
        if ($laporanId = $request->input('laporan_id')) {
            $selectedLaporan = LaporanKabarDuka::find($laporanId);
        }

        // List of active officers
        $petugasList = User::whereIn('role', ['petugas', 'admin'])
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('penugasan.create', compact('laporanList', 'selectedLaporan', 'petugasList'));
    }

    /**
     * Store a newly created task assignment in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        if (!Auth::user()->isAdmin()) {
            abort(403, 'Akses ditolak.');
        }

        $validated = $request->validate([
            'laporan_kabar_duka_id' => ['required', 'exists:laporan_kabar_duka,id'],
            'petugas_id' => ['required', 'exists:users,id'],
            'nama_sopir' => ['nullable', 'string', 'max:255'],
            'judul_tugas' => ['required', 'string', 'max:255'],
            'tim_nama' => ['required', 'string', 'max:100'],
            'tanggal_penugasan' => ['required', 'date'],
            'catatan' => ['nullable', 'string'],
        ], [
            'laporan_kabar_duka_id.required' => 'Pilih laporan kabar duka terkait.',
            'petugas_id.required' => 'Pilih petugas penanggung jawab tugas.',
            'judul_tugas.required' => 'Judul penugasan wajib diisi.',
            'tim_nama.required' => 'Nama tim tugas wajib dipilih/diisi.',
            'tanggal_penugasan.required' => 'Tanggal dan jam penugasan wajib diisi.',
        ]);

        $laporan = LaporanKabarDuka::findOrFail($validated['laporan_kabar_duka_id']);
        $validated['lokasi'] = $laporan->alamat_duka . ', RW ' . $laporan->rw;
        $validated['status'] = 'menunggu';

        $penugasan = Penugasan::create($validated);

        // Update linked report status to 'proses' if still 'menunggu'
        if ($laporan->status === 'menunggu') {
            $laporan->update([
                'status' => 'proses',
                'tahap_pengurusan' => 'Penugasan: ' . $penugasan->tim_nama,
            ]);
        }

        // Record initial status history
        RiwayatPenugasan::create([
            'penugasan_id' => $penugasan->id,
            'user_id' => Auth::id(),
            'status_lama' => null,
            'status_baru' => 'menunggu',
            'catatan' => 'Penugasan baru diterbitkan oleh Administrator (' . Auth::user()->name . '). Petugas: ' . $penugasan->petugas->name . ($penugasan->nama_sopir ? ', Sopir: ' . $penugasan->nama_sopir : '') . '.',
        ]);

        return redirect()->route('penugasan.show', $penugasan)->with(
            'success',
            'Penugasan "' . $penugasan->judul_tugas . '" berhasil diterbitkan kepada ' . $penugasan->petugas->name . '.'
        );
    }

    /**
     * Display the specified task assignment details.
     */
    public function show(Penugasan $penugasan): View
    {
        $user = Auth::user();

        // Security check: Petugas only views their own assignment
        if ($user->isPetugas() && $penugasan->petugas_id !== $user->id) {
            abort(403, 'Akses ditolak: Anda tidak memiliki wewenang untuk melihat detail tugas petugas lain.');
        }

        $penugasan->load(['petugas', 'laporanKabarDuka', 'riwayat.user']);

        return view('penugasan.show', compact('penugasan', 'user'));
    }

    /**
     * Update task status (Permitted for Admin or the assigned Petugas).
     */
    public function updateStatus(Request $request, Penugasan $penugasan): RedirectResponse
    {
        $user = Auth::user();

        // Security check
        if ($user->isPetugas() && $penugasan->petugas_id !== $user->id) {
            abort(403, 'Akses ditolak: Anda hanya berwenang memperbarui status tugas yang ditugaskan kepada Anda.');
        }

        $validated = $request->validate([
            'status' => ['required', 'in:menunggu,proses,selesai'],
            'catatan' => ['nullable', 'string', 'max:500'],
        ], [
            'status.required' => 'Status pekerjaan wajib dipilih.',
            'status.in' => 'Pilihan status pekerjaan tidak valid.',
        ]);

        $statusLama = $penugasan->status;
        $statusBaru = $validated['status'];

        $penugasan->update([
            'status' => $statusBaru,
        ]);

        // Record history of status change
        RiwayatPenugasan::create([
            'penugasan_id' => $penugasan->id,
            'user_id' => $user->id,
            'status_lama' => $statusLama,
            'status_baru' => $statusBaru,
            'catatan' => $validated['catatan'] ?: 'Status diperbarui menjadi ' . ucfirst($statusBaru) . ' oleh ' . $user->name . ' (' . $user->role_label . ').',
        ]);

        // Sync with linked LaporanKabarDuka
        if ($laporan = $penugasan->laporanKabarDuka) {
            if ($statusBaru === 'selesai') {
                $laporan->update([
                    'status' => 'selesai',
                    'tahap_pengurusan' => 'Pemakaman Selesai',
                ]);
            } elseif ($statusBaru === 'proses') {
                $laporan->update([
                    'status' => 'proses',
                    'tahap_pengurusan' => 'Sedang Diproses (' . $penugasan->tim_nama . ')',
                ]);
            }
        }

        return redirect()->route('penugasan.show', $penugasan)->with(
            'success',
            'Status tugas berhasil diperbarui menjadi "' . ucfirst($statusBaru) . '".'
        );
    }

    /**
     * Remove the specified task assignment from storage (Admin only).
     */
    public function destroy(Penugasan $penugasan): RedirectResponse
    {
        if (!Auth::user()->isAdmin()) {
            abort(403, 'Hanya Administrator yang berwenang menghapus penugasan.');
        }

        $judul = $penugasan->judul_tugas;
        $penugasan->delete();

        return redirect()->route('penugasan.index')->with(
            'success',
            'Penugasan "' . $judul . '" berhasil dihapus.'
        );
    }
}
