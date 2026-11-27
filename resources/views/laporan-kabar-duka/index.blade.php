@extends('layouts.app')

@section('title', 'Laporan Kabar Duka')

@section('content')
<!-- Page Header -->
<div class="page-header">
    <div>
        <h1 class="page-title">Laporan Kabar Duka</h1>
        <p class="page-subtitle">
            Pencatatan laporan kematian warga dan pelacakan status fardhu kifayah jenazah.
            @if(Auth::user()->isKetuaRw())
                <span class="badge bg-primary-subtle-sipeja border text-success ms-1">
                    <i class="fa-solid fa-map-location-dot me-1"></i> Khusus Wilayah RW {{ Auth::user()->rw }}
                </span>
            @endif
        </p>
    </div>
    <div class="d-flex gap-2">
        @if(Auth::user()->hasRole(['admin', 'ketua_rw']))
            <a href="{{ route('laporan-kabar-duka.create') }}" class="btn btn-primary-sipeja shadow-sm">
                <i class="fa-solid fa-plus me-1"></i> Tambah Laporan Kabar Duka
            </a>
        @endif
    </div>
</div>

<!-- Ketua RW Notice -->
@if(Auth::user()->isKetuaRw())
    <div class="alert alert-info border-0 shadow-sm small py-2 px-3 mb-3 d-flex align-items-center gap-2">
        <i class="fa-solid fa-shield-halved fs-5"></i>
        <div>
            Sebagai <strong>Ketua RW {{ Auth::user()->rw }}</strong>, Anda hanya dapat melihat laporan warga yang beralamat di dalam wilayah <strong>RW {{ Auth::user()->rw }}</strong>.
        </div>
    </div>
@endif

<!-- Main Card & Filter -->
<div class="sipeja-card">
    <div class="sipeja-card-header flex-wrap gap-2">
        <h5 class="sipeja-card-title">
            <i class="fa-solid fa-list-ul me-2 text-primary-sipeja"></i>
            Daftar Laporan Kabar Duka ({{ $reports->total() }} Data)
        </h5>

        <!-- Filter & Search Form -->
        <form action="{{ route('laporan-kabar-duka.index') }}" method="GET" class="d-flex align-items-center gap-2 flex-wrap">
            <!-- Search Name -->
            <div class="input-group input-group-sm" style="min-width: 200px;">
                <input type="text" 
                       name="search" 
                       class="form-control" 
                       placeholder="Cari nama warga / kode..." 
                       value="{{ request('search') }}">
                <button class="btn btn-outline-secondary" type="submit">
                    <i class="fa-solid fa-magnifying-glass"></i>
                </button>
            </div>

            <!-- Filter RW (Admin / Petugas / Bendahara only) -->
            @if(!Auth::user()->isKetuaRw())
                <select name="rw" class="form-select form-select-sm" style="width: 120px;" onchange="this.form.submit()">
                    <option value="">Semua RW</option>
                    @foreach($rwList ?? [] as $rwOption)
                        <option value="{{ $rwOption }}" {{ request('rw') == $rwOption ? 'selected' : '' }}>
                            RW {{ $rwOption }}
                        </option>
                    @endforeach
                </select>
            @endif

            <!-- Filter Status -->
            <select name="status" class="form-select form-select-sm" style="width: 130px;" onchange="this.form.submit()">
                <option value="">Semua Status</option>
                <option value="menunggu" {{ request('status') === 'menunggu' ? 'selected' : '' }}>Menunggu</option>
                <option value="proses" {{ request('status') === 'proses' ? 'selected' : '' }}>Diproses</option>
                <option value="selesai" {{ request('status') === 'selesai' ? 'selected' : '' }}>Selesai</option>
            </select>

            <!-- Filter Date -->
            <input type="date" 
                   name="date" 
                   class="form-control form-control-sm" 
                   style="width: 135px;" 
                   value="{{ request('date') }}" 
                   onchange="this.form.submit()" 
                   title="Filter tanggal wafat">

            @if(request('search') || request('rw') || request('status') || request('date'))
                <a href="{{ route('laporan-kabar-duka.index') }}" class="btn btn-sm btn-light text-muted" title="Reset Filter">
                    <i class="fa-solid fa-rotate-left"></i>
                </a>
            @endif
        </form>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light small text-muted text-uppercase">
                <tr>
                    <th class="ps-3">No. Registrasi</th>
                    <th>Nama Almarhum / Ah</th>
                    <th>Usia / JK</th>
                    <th>Waktu Meninggal</th>
                    <th>Wilayah</th>
                    <th>Alamat Duka</th>
                    <th>Keluarga / Telepon</th>
                    <th>Status Fardhu Kifayah</th>
                    <th class="text-end pe-3">Aksi</th>
                </tr>
            </thead>
            <tbody class="small">
                @forelse($reports as $report)
                    <tr>
                        <td class="ps-3 fw-semibold text-dark-sipeja">
                            <a href="{{ route('laporan-kabar-duka.show', $report) }}" class="text-decoration-none text-dark-sipeja">
                                {{ $report->kode_laporan }}
                            </a>
                        </td>
                        <td>
                            <div class="fw-bold text-dark">{{ $report->nama_jenazah }}</div>
                            @if($report->penugasan->count() > 0)
                                <span class="badge bg-primary-subtle-sipeja" style="font-size: 0.7rem;">
                                    <i class="fa-solid fa-user-check me-1"></i> {{ $report->penugasan->count() }} Penugasan
                                </span>
                            @else
                                <span class="badge bg-secondary-subtle text-muted" style="font-size: 0.7rem;">
                                    Belum ditugaskan
                                </span>
                            @endif
                        </td>
                        <td>
                            {{ $report->usia ? $report->usia . ' Thn' : '-' }} • 
                            {{ $report->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan' }}
                        </td>
                        <td>{{ $report->tanggal_wafat->format('d M Y, H:i') }} WIB</td>
                        <td>
                            <span class="badge bg-light text-dark border">
                                RW {{ $report->rw }}
                            </span>
                        </td>
                        <td>
                            <div class="text-truncate" style="max-width: 170px;" title="{{ $report->alamat_duka }}">
                                {{ $report->alamat_duka }}
                            </div>
                        </td>
                        <td>
                            <div class="fw-medium text-dark">{{ $report->nama_pelapor }}</div>
                            <small class="text-muted"><i class="fa-solid fa-phone me-1"></i>{{ $report->kontak_pelapor }}</small>
                        </td>
                        <td>
                            @if($report->status === 'proses')
                                <span class="badge bg-warning-subtle text-warning-emphasis rounded-pill px-2 py-1">
                                    <i class="fa-solid fa-spinner fa-spin me-1"></i> {{ $report->tahap_pengurusan }}
                                </span>
                            @elseif($report->status === 'selesai')
                                <span class="badge bg-success-subtle text-success-emphasis rounded-pill px-2 py-1">
                                    <i class="fa-solid fa-check me-1"></i> {{ $report->tahap_pengurusan }}
                                </span>
                            @else
                                <span class="badge bg-secondary-subtle text-secondary rounded-pill px-2 py-1">
                                    {{ $report->tahap_pengurusan }}
                                </span>
                            @endif
                        </td>
                        <td class="text-end pe-3">
                            <div class="d-inline-flex gap-1">
                                <a href="{{ route('laporan-kabar-duka.show', $report) }}" class="btn btn-sm btn-outline-secondary py-1 px-2 rounded-2" title="Detail Laporan">
                                    <i class="fa-regular fa-eye"></i>
                                </a>

                                @if(Auth::user()->isAdmin())
                                    <a href="{{ route('laporan-kabar-duka.edit', $report) }}" class="btn btn-sm btn-outline-secondary py-1 px-2 rounded-2" title="Ubah Data">
                                        <i class="fa-regular fa-pen-to-square"></i>
                                    </a>

                                    <form action="{{ route('laporan-kabar-duka.destroy', $report) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus laporan kabar duka {{ $report->nama_jenazah }} ({{ $report->kode_laporan }})?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger py-1 px-2 rounded-2" title="Hapus Laporan">
                                            <i class="fa-regular fa-trash-can"></i>
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" class="text-center py-4 text-muted">
                            <i class="fa-solid fa-inbox fs-3 d-block mb-2"></i>
                            Tidak ada data laporan kabar duka yang sesuai dengan pencarian atau filter.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($reports->hasPages())
        <div class="p-3 border-top">
            {{ $reports->links() }}
        </div>
    @endif
</div>
@endsection
