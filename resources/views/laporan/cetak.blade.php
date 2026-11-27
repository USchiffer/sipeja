<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $judulLaporan }} - SIPEJA</title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">

    <style>
        body {
            font-family: 'Times New Roman', Times, serif, sans-serif;
            color: #000;
            background-color: #fff;
            margin: 0;
            padding: 20px;
        }

        .kop-surat {
            border-bottom: 3px double #000;
            padding-bottom: 12px;
            margin-bottom: 20px;
        }

        .kop-logo {
            width: 70px;
            height: auto;
        }

        .kop-title {
            font-size: 1.4rem;
            font-weight: bold;
            letter-spacing: 1px;
            margin: 0;
            color: #006B32;
        }

        .kop-subtitle {
            font-size: 0.95rem;
            font-weight: bold;
            margin: 2px 0;
        }

        .kop-address {
            font-size: 0.8rem;
            color: #333;
            margin: 0;
        }

        .judul-laporan {
            text-align: center;
            font-size: 1.15rem;
            font-weight: bold;
            text-transform: uppercase;
            text-decoration: underline;
            margin-bottom: 4px;
        }

        .meta-laporan {
            text-align: center;
            font-size: 0.85rem;
            margin-bottom: 20px;
            color: #444;
        }

        .table-laporan {
            width: 100%;
            border-collapse: collapse;
            font-size: 0.85rem;
            margin-bottom: 20px;
        }

        .table-laporan th, .table-laporan td {
            border: 1px solid #000;
            padding: 6px 8px;
            vertical-align: middle;
        }

        .table-laporan th {
            background-color: #f0f0f0 !important;
            font-weight: bold;
            text-align: center;
            text-transform: uppercase;
            font-size: 0.8rem;
        }

        .signature-box {
            margin-top: 40px;
            width: 100%;
            font-size: 0.85rem;
        }

        .no-print {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 9999;
        }

        @media print {
            .no-print {
                display: none !important;
            }
            body {
                padding: 0;
            }
            @page {
                margin: 1.5cm;
            }
        }
    </style>
</head>
<body>

    {{-- Tombol Melayang Print & Tutup --}}
    <div class="no-print d-flex gap-2">
        <button type="button" class="btn btn-primary shadow" onclick="window.print()">
            <i class="fa-solid fa-print me-1"></i> Cetak Dokumen
        </button>
        <button type="button" class="btn btn-secondary shadow" onclick="window.close()">
            <i class="fa-solid fa-xmark me-1"></i> Tutup
        </button>
    </div>

    {{-- KOP SURAT FORMAL SIPEJA --}}
    <div class="kop-surat d-flex align-items-center gap-3">
        <img src="{{ asset('images/logo-icon.svg') }}" alt="Logo" class="kop-logo">
        <div class="flex-grow-1 text-center">
            <h1 class="kop-title">SIPEJA - SISTEM INFORMASI PENGURUSAN JENAZAH</h1>
            <p class="kop-subtitle">RUKUN KEMATIAN MASYARAKAT & PELAYANAN FARDHU KIFAYAH</p>
            <p class="kop-address">Sekretariat Utama: Jl. Masjid As-Salam No. 1, Kelurahan Berseri | Layanan 24 Jam: 0812-3456-7890 | Website: sipeja.local</p>
        </div>
    </div>

    {{-- JUDUL LAPORAN --}}
    <div class="judul-laporan">{{ $judulLaporan }}</div>
    <div class="meta-laporan">
        Periode: 
        @if(!empty($startDate) && !empty($endDate))
            {{ date('d/m/Y', strtotime($startDate)) }} s/d {{ date('d/m/Y', strtotime($endDate)) }}
        @elseif(!empty($bulan) && !empty($tahun))
            Bulan {{ $bulan }} Tahun {{ $tahun }}
        @elseif(!empty($tahun))
            Tahun {{ $tahun }}
        @else
            Semua Periode Tercatat
        @endif
        @if(!empty($rwScope))
            | Wilayah: RW {{ $rwScope }}
        @endif
        | Tanggal Cetak: {{ $tanggalCetak }} WIB
    </div>

    {{-- 1. KONTEN CETAK: KABAR DUKA --}}
    @if($jenis === 'kabar-duka')
        <table class="table-laporan">
            <thead>
                <tr>
                    <th style="width: 4%;">No</th>
                    <th style="width: 14%;">Kode</th>
                    <th>Nama Almarhum / Almarhumah</th>
                    <th style="width: 10%;">Usia / JK</th>
                    <th style="width: 16%;">Tanggal Wafat</th>
                    <th>Alamat Domisili</th>
                    <th style="width: 10%;">RW / RT</th>
                    <th style="width: 15%;">Status Pengurusan</th>
                </tr>
            </thead>
            <tbody>
                @forelse($laporanKabarDukaList as $idx => $item)
                    <tr>
                        <td class="text-center">{{ $idx + 1 }}</td>
                        <td class="text-center font-monospace">{{ $item->kode_laporan }}</td>
                        <td><strong>{{ $item->nama_jenazah }}</strong></td>
                        <td class="text-center">{{ $item->usia ? $item->usia . ' Th' : '-' }} ({{ $item->jenis_kelamin }})</td>
                        <td class="text-center">{{ $item->tanggal_wafat->translatedFormat('d/m/Y H:i') }}</td>
                        <td>{{ $item->alamat_duka }}</td>
                        <td class="text-center">RW {{ $item->rw }} {{ $item->rt ? '/ RT ' . $item->rt : '' }}</td>
                        <td class="text-center">{{ $item->tahap_pengurusan ?: ucfirst($item->status) }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center py-3">Tidak ada data kabar duka.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div class="small mb-3">
            <strong>Rekapitulasi:</strong> Total Jenazah: {{ $totalJenazah }} Jiwa | Proses: {{ $totalProses }} | Selesai: {{ $totalSelesai }}
        </div>

    {{-- 2. KONTEN CETAK: PENUGASAN --}}
    @elseif($jenis === 'penugasan')
        <table class="table-laporan">
            <thead>
                <tr>
                    <th style="width: 4%;">No</th>
                    <th style="width: 16%;">Tanggal Tugas</th>
                    <th>Uraian Tugas</th>
                    <th style="width: 16%;">Nama Petugas</th>
                    <th style="width: 18%;">Tim & Lokasi</th>
                    <th>Jenazah Terkait</th>
                    <th style="width: 12%;">Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($penugasanList as $idx => $t)
                    <tr>
                        <td class="text-center">{{ $idx + 1 }}</td>
                        <td class="text-center">{{ $t->tanggal_penugasan->translatedFormat('d/m/Y H:i') }}</td>
                        <td><strong>{{ $t->judul_tugas }}</strong></td>
                        <td>{{ $t->petugas->name ?? '-' }}</td>
                        <td>{{ $t->tim_nama }}<br><small>{{ $t->lokasi }}</small></td>
                        <td>{{ $t->laporanKabarDuka->nama_jenazah ?? '-' }}</td>
                        <td class="text-center">{{ ucfirst($t->status) }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center py-3">Tidak ada data penugasan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div class="small mb-3">
            <strong>Rekapitulasi:</strong> Total Penugasan: {{ $totalTugas }} | Menunggu: {{ $totalTugasMenunggu }} | Sedang Proses: {{ $totalTugasProses }} | Selesai: {{ $totalTugasSelesai }}
        </div>

    {{-- 3. KONTEN CETAK: ASET & PERLENGKAPAN --}}
    @elseif($jenis === 'aset-perlengkapan')
        <h6 class="fw-bold mb-1">A. ASET TETAP & PERALATAN OPERASIONAL</h6>
        <table class="table-laporan mb-3">
            <thead>
                <tr>
                    <th style="width: 4%;">No</th>
                    <th style="width: 14%;">Kode Aset</th>
                    <th>Nama Aset / Peralatan</th>
                    <th style="width: 18%;">Kategori</th>
                    <th style="width: 12%;">Jumlah</th>
                    <th style="width: 16%;">Kondisi Fisik</th>
                    <th>Keterangan</th>
                </tr>
            </thead>
            <tbody>
                @forelse($asetList as $idx => $a)
                    <tr>
                        <td class="text-center">{{ $idx + 1 }}</td>
                        <td class="text-center font-monospace">{{ $a->kode_aset }}</td>
                        <td><strong>{{ $a->nama_barang }}</strong></td>
                        <td>{{ $a->kategori }}</td>
                        <td class="text-center">{{ $a->stok }} {{ $a->satuan }}</td>
                        <td class="text-center">{{ $a->kondisi }}</td>
                        <td>{{ $a->keterangan ?: '-' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center py-2">Belum ada aset tetap.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <h6 class="fw-bold mb-1">B. PERLENGKAPAN HABIS PAKAI PEMULASARAAN</h6>
        <table class="table-laporan">
            <thead>
                <tr>
                    <th style="width: 4%;">No</th>
                    <th style="width: 14%;">Kode Item</th>
                    <th>Nama Perlengkapan</th>
                    <th style="width: 18%;">Kategori</th>
                    <th style="width: 12%;">Sisa Stok</th>
                    <th style="width: 12%;">Batas Min.</th>
                    <th style="width: 14%;">Status Stok</th>
                </tr>
            </thead>
            <tbody>
                @forelse($perlengkapanList as $idx => $p)
                    @php $isLow = $p->stok <= $p->minimum_stok; @endphp
                    <tr>
                        <td class="text-center">{{ $idx + 1 }}</td>
                        <td class="text-center font-monospace">{{ $p->kode_aset }}</td>
                        <td><strong>{{ $p->nama_barang }}</strong></td>
                        <td>{{ $p->kategori }}</td>
                        <td class="text-center"><strong>{{ $p->stok }}</strong> {{ $p->satuan }}</td>
                        <td class="text-center">{{ $p->minimum_stok }} {{ $p->satuan }}</td>
                        <td class="text-center">{{ $isLow ? 'MENIPIS (<= Min)' : 'Aman' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center py-2">Belum ada perlengkapan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

    {{-- 4. KONTEN CETAK: KEUANGAN --}}
    @elseif($jenis === 'keuangan')
        <h6 class="fw-bold mb-1">A. MUTASI TRANSAKSI KAS</h6>
        <table class="table-laporan mb-3">
            <thead>
                <tr>
                    <th style="width: 4%;">No</th>
                    <th style="width: 12%;">Tanggal</th>
                    <th style="width: 14%;">Kode</th>
                    <th>Keterangan / Pos Anggaran</th>
                    <th style="width: 16%;">Kategori</th>
                    <th style="width: 10%;">Wilayah</th>
                    <th style="width: 16%;">Pemasukan</th>
                    <th style="width: 16%;">Pengeluaran</th>
                </tr>
            </thead>
            <tbody>
                @forelse($transaksiList as $idx => $trx)
                    <tr>
                        <td class="text-center">{{ $idx + 1 }}</td>
                        <td class="text-center">{{ $trx->tanggal->format('d/m/Y') }}</td>
                        <td class="text-center font-monospace">{{ $trx->kode_transaksi }}</td>
                        <td>{{ $trx->deskripsi }}</td>
                        <td>{{ $trx->kategori }}</td>
                        <td class="text-center">{{ $trx->rw ? 'RW ' . $trx->rw : 'Pusat' }}</td>
                        <td class="text-end">{{ $trx->jenis === 'pemasukan' ? 'Rp ' . number_format($trx->nominal, 0, ',', '.') : '-' }}</td>
                        <td class="text-end">{{ $trx->jenis === 'pengeluaran' ? 'Rp ' . number_format($trx->nominal, 0, ',', '.') : '-' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center py-2">Tidak ada transaksi kas.</td>
                    </tr>
                @endforelse
            </tbody>
            <tfoot>
                <tr style="background-color: #f8f9fa; font-weight: bold;">
                    <td colspan="6" class="text-center">TOTAL MUTASI</td>
                    <td class="text-end">Rp {{ number_format($totalPemasukan, 0, ',', '.') }}</td>
                    <td class="text-end">Rp {{ number_format($totalPengeluaran, 0, ',', '.') }}</td>
                </tr>
                <tr style="background-color: #e9ecef; font-weight: bold; font-size: 0.9rem;">
                    <td colspan="6" class="text-center">SALDO KAS (Pemasukan - Pengeluaran)</td>
                    <td colspan="2" class="text-center">Rp {{ number_format($saldoKas, 0, ',', '.') }}</td>
                </tr>
            </tfoot>
        </table>

        <h6 class="fw-bold mb-1">B. REKAPITULASI PEMBAYARAN IURAN WARGA</h6>
        <table class="table-laporan">
            <thead>
                <tr>
                    <th style="width: 4%;">No</th>
                    <th style="width: 14%;">Kode Iuran</th>
                    <th>Nama Kepala Keluarga</th>
                    <th style="width: 12%;">Wilayah</th>
                    <th style="width: 16%;">Periode</th>
                    <th style="width: 14%;">Tanggal Bayar</th>
                    <th style="width: 16%;">Nominal</th>
                    <th style="width: 12%;">Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($iuranList as $idx => $iur)
                    <tr>
                        <td class="text-center">{{ $idx + 1 }}</td>
                        <td class="text-center font-monospace">{{ $iur->kode_pembayaran }}</td>
                        <td><strong>{{ $iur->kepalaKeluarga->nama_lengkap ?? '-' }}</strong></td>
                        <td class="text-center">RW {{ $iur->kepalaKeluarga->rw ?? '-' }}</td>
                        <td class="text-center">{{ $iur->periode_label }}</td>
                        <td class="text-center">{{ $iur->tanggal_bayar ? $iur->tanggal_bayar->format('d/m/Y') : '-' }}</td>
                        <td class="text-end">Rp {{ number_format($iur->nominal, 0, ',', '.') }}</td>
                        <td class="text-center">{{ ucfirst($iur->status) }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center py-2">Tidak ada data iuran warga.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    @endif

    {{-- TANDA TANGAN FORMAL --}}
    <table class="signature-box">
        <tr>
            <td style="width: 60%; border: none;"></td>
            <td style="width: 40%; text-align: center; border: none;">
                Jakarta, {{ now()->translatedFormat('d F Y') }}<br>
                Petugas / Pengelola SIPEJA,<br><br><br><br>
                <strong><u>{{ $user->name }}</u></strong><br>
                Jabatan: {{ $user->role_label }}
            </td>
        </tr>
    </table>

    <script>
        // Otomatis muncul dialog print saat halaman cetak dimuat
        window.onload = function() {
            setTimeout(function() {
                window.print();
            }, 600);
        };
    </script>
</body>
</html>
