@extends('layouts.app')

@section('title', 'Riwayat Transaksi Stok Perlengkapan')

@section('content')
<div class="page-header d-flex flex-wrap justify-content-between align-items-center gap-2">
    <div>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-1 small">
                <li class="breadcrumb-item"><a href="{{ route('aset-dan-perlengkapan') }}" class="text-decoration-none text-muted">Aset & Perlengkapan</a></li>
                <li class="breadcrumb-item active" aria-current="page">Riwayat Transaksi Stok</li>
            </ol>
        </nav>
        <h1 class="page-title">Riwayat Keluar & Masuk Perlengkapan</h1>
        <p class="page-subtitle">Seluruh pencatatan barang masuk (pembelian/restok) dan keluar (digunakan fardhu kifayah) tersimpan otomatis di sini.</p>
    </div>
    <a href="{{ route('aset-dan-perlengkapan') }}" class="btn btn-outline-secondary">
        <i class="fa-solid fa-arrow-left me-1"></i> Kembali ke Inventaris
    </a>
</div>

{{-- FILTER PENCARIAN RIWAYAT --}}
<div class="sipeja-card mb-4 p-3">
    <form method="GET" action="{{ route('stok.riwayat') }}" class="row g-2 align-items-end">
        <div class="col-md-4">
            <label class="form-label small fw-semibold text-muted">Pilih Barang Perlengkapan</label>
            <select name="aset_id" class="form-select form-select-sm">
                <option value="">-- Semua Perlengkapan --</option>
                @foreach($perlengkapanList as $item)
                    <option value="{{ $item->id }}" {{ request('aset_id') == $item->id ? 'selected' : '' }}>
                        {{ $item->kode_aset }} - {{ $item->nama_barang }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <label class="form-label small fw-semibold text-muted">Jenis Transaksi</label>
            <select name="jenis" class="form-select form-select-sm">
                <option value="">Semua (Masuk & Keluar)</option>
                <option value="masuk" {{ request('jenis') == 'masuk' ? 'selected' : '' }}>Barang Masuk</option>
                <option value="keluar" {{ request('jenis') == 'keluar' ? 'selected' : '' }}>Barang Keluar</option>
            </select>
        </div>
        <div class="col-md-2">
            <label class="form-label small fw-semibold text-muted">Tanggal Mulai</label>
            <input type="date" name="start_date" class="form-control form-control-sm" value="{{ request('start_date') }}">
        </div>
        <div class="col-md-2">
            <label class="form-label small fw-semibold text-muted">Tanggal Selesai</label>
            <input type="date" name="end_date" class="form-control form-control-sm" value="{{ request('end_date') }}">
        </div>
        <div class="col-md-2 d-flex gap-2">
            <button type="submit" class="btn btn-success btn-sm w-100">
                <i class="fa-solid fa-filter me-1"></i> Filter
            </button>
            @if(request()->hasAny(['aset_id', 'jenis', 'start_date', 'end_date']))
                <a href="{{ route('stok.riwayat') }}" class="btn btn-outline-secondary btn-sm" title="Reset filter">
                    <i class="fa-solid fa-rotate-left"></i>
                </a>
            @endif
        </div>
    </form>
</div>

{{-- TABEL RIWAYAT TRANSAKSI --}}
<div class="sipeja-card shadow-sm border-0">
    <div class="sipeja-card-header bg-white border-bottom p-3 d-flex justify-content-between align-items-center">
        <h5 class="sipeja-card-title text-dark mb-0">
            <i class="fa-solid fa-clock-rotate-left text-primary-sipeja me-2"></i> Log Catatan Transaksi Barang
        </h5>
        <span class="badge bg-light text-dark border">Total: {{ $transaksiList->total() }} Catatan</span>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light small text-muted text-uppercase">
                <tr>
                    <th class="ps-3" style="width: 110px;">Tanggal</th>
                    <th>Nama Barang Perlengkapan</th>
                    <th style="width: 130px;">Jenis</th>
                    <th class="text-center" style="width: 100px;">Jumlah</th>
                    <th class="text-center" style="width: 110px;">Sebelum</th>
                    <th class="text-center" style="width: 110px;">Sesudah</th>
                    <th>Keterangan / Keperluan</th>
                    <th class="pe-3" style="width: 150px;">Petugas / Admin</th>
                </tr>
            </thead>
            <tbody class="small">
                @forelse($transaksiList as $tx)
                    <tr>
                        <td class="ps-3 text-secondary font-monospace">
                            {{ $tx->tanggal->format('d/m/Y') }}
                        </td>
                        <td>
                            <div class="fw-semibold text-dark">{{ $tx->aset->nama_barang ?? '-' }}</div>
                            <small class="text-muted font-monospace">{{ $tx->aset->kode_aset ?? '-' }} ({{ $tx->aset->kategori ?? '-' }})</small>
                        </td>
                        <td>
                            @if($tx->jenis === 'masuk')
                                <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1">
                                    <i class="fa-solid fa-arrow-down me-1"></i> Masuk
                                </span>
                            @else
                                <span class="badge bg-danger-subtle text-danger border border-danger-subtle px-2 py-1">
                                    <i class="fa-solid fa-arrow-up me-1"></i> Keluar
                                </span>
                            @endif
                        </td>
                        <td class="text-center fw-bold fs-6 {{ $tx->jenis === 'masuk' ? 'text-success' : 'text-danger' }}">
                            {{ $tx->jenis === 'masuk' ? '+' : '-' }}{{ $tx->jumlah }} <small class="text-muted fw-normal" style="font-size: 0.75rem;">{{ $tx->aset->satuan ?? '' }}</small>
                        </td>
                        <td class="text-center text-muted">
                            {{ $tx->stok_sebelum }}
                        </td>
                        <td class="text-center fw-semibold text-dark">
                            {{ $tx->stok_sesudah }}
                        </td>
                        <td class="text-secondary">
                            {{ $tx->keterangan ?: '-' }}
                        </td>
                        <td class="pe-3 text-dark">
                            <i class="fa-solid fa-user-circle text-muted me-1"></i> {{ $tx->user->name ?? 'Admin' }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center py-5 text-muted">
                            <i class="fa-solid fa-clock-rotate-left fs-2 mb-2 d-block text-secondary"></i>
                            Tidak ada riwayat transaksi stok yang cocok dengan kriteria pencarian.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($transaksiList->hasPages())
        <div class="p-3 border-top d-flex justify-content-end">
            {{ $transaksiList->links() }}
        </div>
    @endif
</div>
@endsection
