<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>{{ $judulLaporan }}</title>
    <style>
        @page {
            margin: 1.2cm;
        }
        body {
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
            font-size: 10px;
            color: #222;
            line-height: 1.3;
        }
        .header-kop {
            border-bottom: 2px solid #000;
            padding-bottom: 8px;
            margin-bottom: 12px;
            text-align: center;
        }
        .title-kop {
            font-size: 15px;
            font-weight: bold;
            color: #006B32;
            margin: 0;
            letter-spacing: 0.5px;
        }
        .subtitle-kop {
            font-size: 11px;
            font-weight: bold;
            margin: 2px 0;
            color: #111;
        }
        .address-kop {
            font-size: 8px;
            color: #555;
            margin: 0;
        }
        .report-title {
            text-align: center;
            font-size: 12px;
            font-weight: bold;
            text-transform: uppercase;
            text-decoration: underline;
            margin-bottom: 3px;
        }
        .report-meta {
            text-align: center;
            font-size: 9px;
            color: #555;
            margin-bottom: 14px;
        }
        table.data-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 14px;
        }
        table.data-table th, table.data-table td {
            border: 1px solid #444;
            padding: 5px 6px;
            font-size: 9px;
        }
        table.data-table th {
            background-color: #f2f2f2;
            font-weight: bold;
            text-align: center;
            text-transform: uppercase;
            font-size: 8.5px;
        }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .text-left { text-align: left; }
        .font-bold { font-weight: bold; }
        .text-green { color: #00843D; }
        .text-red { color: #d9534f; }
        .badge {
            display: inline-block;
            padding: 2px 4px;
            font-size: 8px;
            border-radius: 2px;
            background: #eee;
        }
        .sign-table {
            width: 100%;
            margin-top: 25px;
            border-collapse: collapse;
        }
        .sign-table td {
            border: none;
            padding: 0;
            font-size: 9px;
        }
    </style>
</head>
<body>

    {{-- KOP LAPORAN SIPEJA --}}
    <div class="header-kop">
        <div class="title-kop">SIPEJA - SISTEM INFORMASI PENGURUSAN JENAZAH</div>
        <div class="subtitle-kop">RUKUN KEMATIAN MASYARAKAT & PELAYANAN FARDHU KIFAYAH</div>
        <div class="address-kop">Sekretariat: Komplek Masjid As-Salam, Kelurahan Berseri | Layanan Darurat 24 Jam: 0812-3456-7890</div>
    </div>

    {{-- JUDUL DAN PERIODE --}}
    <div class="report-title">{{ $judulLaporan }}</div>
    <div class="report-meta">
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
        | Dicetak pada: {{ $tanggalCetak }} WIB
    </div>

    {{-- 1. PDF: KABAR DUKA --}}
    @if($jenis === 'kabar-duka')
        <table class="data-table">
            <thead>
                <tr>
                    <th style="width: 4%;">No</th>
                    <th style="width: 14%;">Kode</th>
                    <th>Nama Jenazah</th>
                    <th style="width: 10%;">Usia/JK</th>
                    <th style="width: 16%;">Tanggal Wafat</th>
                    <th>Alamat Duka</th>
                    <th style="width: 10%;">RW/RT</th>
                    <th style="width: 15%;">Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($laporanKabarDukaList as $idx => $item)
                    <tr>
                        <td class="text-center">{{ $idx + 1 }}</td>
                        <td class="text-center">{{ $item->kode_laporan }}</td>
                        <td class="font-bold">{{ $item->nama_jenazah }}</td>
                        <td class="text-center">{{ $item->usia ? $item->usia . ' Th' : '-' }} ({{ $item->jenis_kelamin }})</td>
                        <td class="text-center">{{ $item->tanggal_wafat->translatedFormat('d/m/Y H:i') }}</td>
                        <td>{{ $item->alamat_duka }}</td>
                        <td class="text-center">RW {{ $item->rw }} {{ $item->rt ? '/ RT ' . $item->rt : '' }}</td>
                        <td class="text-center">{{ $item->tahap_pengurusan ?: ucfirst($item->status) }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center">Tidak ada data kabar duka.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        <div style="font-size: 8.5px; margin-top: 4px;">
            <strong>Ringkasan:</strong> Total Jenazah: {{ $totalJenazah }} Jiwa | Proses: {{ $totalProses }} | Selesai: {{ $totalSelesai }}
        </div>

    {{-- 2. PDF: PENUGASAN --}}
    @elseif($jenis === 'penugasan')
        <table class="data-table">
            <thead>
                <tr>
                    <th style="width: 4%;">No</th>
                    <th style="width: 15%;">Tanggal</th>
                    <th>Uraian Tugas</th>
                    <th style="width: 16%;">Petugas</th>
                    <th style="width: 18%;">Tim & Lokasi</th>
                    <th>Jenazah</th>
                    <th style="width: 12%;">Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($penugasanList as $idx => $t)
                    <tr>
                        <td class="text-center">{{ $idx + 1 }}</td>
                        <td class="text-center">{{ $t->tanggal_penugasan->translatedFormat('d/m/Y H:i') }}</td>
                        <td class="font-bold">{{ $t->judul_tugas }}</td>
                        <td>{{ $t->petugas->name ?? '-' }}</td>
                        <td>{{ $t->tim_nama }} - {{ $t->lokasi }}</td>
                        <td>{{ $t->laporanKabarDuka->nama_jenazah ?? '-' }}</td>
                        <td class="text-center">{{ ucfirst($t->status) }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center">Tidak ada data penugasan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        <div style="font-size: 8.5px; margin-top: 4px;">
            <strong>Ringkasan:</strong> Total: {{ $totalTugas }} | Menunggu: {{ $totalTugasMenunggu }} | Proses: {{ $totalTugasProses }} | Selesai: {{ $totalTugasSelesai }}
        </div>

    {{-- 3. PDF: ASET DAN PERLENGKAPAN --}}
    @elseif($jenis === 'aset-perlengkapan')
        <div class="font-bold" style="font-size: 10px; margin-bottom: 4px;">A. DAFTAR ASET TETAP & PERALATAN</div>
        <table class="data-table">
            <thead>
                <tr>
                    <th style="width: 4%;">No</th>
                    <th style="width: 14%;">Kode Aset</th>
                    <th>Nama Aset</th>
                    <th style="width: 18%;">Kategori</th>
                    <th style="width: 12%;">Jumlah</th>
                    <th style="width: 15%;">Kondisi</th>
                    <th>Keterangan</th>
                </tr>
            </thead>
            <tbody>
                @forelse($asetList as $idx => $a)
                    <tr>
                        <td class="text-center">{{ $idx + 1 }}</td>
                        <td class="text-center">{{ $a->kode_aset }}</td>
                        <td class="font-bold">{{ $a->nama_barang }}</td>
                        <td>{{ $a->kategori }}</td>
                        <td class="text-center">{{ $a->stok }} {{ $a->satuan }}</td>
                        <td class="text-center">{{ $a->kondisi }}</td>
                        <td>{{ $a->keterangan ?: '-' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center">Belum ada aset tetap.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div class="font-bold" style="font-size: 10px; margin-top: 10px; margin-bottom: 4px;">B. DAFTAR PERLENGKAPAN PEMULASARAAN</div>
        <table class="data-table">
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
                        <td class="text-center">{{ $p->kode_aset }}</td>
                        <td class="font-bold">{{ $p->nama_barang }}</td>
                        <td>{{ $p->kategori }}</td>
                        <td class="text-center font-bold">{{ $p->stok }} {{ $p->satuan }}</td>
                        <td class="text-center">{{ $p->minimum_stok }} {{ $p->satuan }}</td>
                        <td class="text-center font-bold {{ $isLow ? 'text-red' : 'text-green' }}">
                            {{ $isLow ? 'MENIPIS (<= Min)' : 'Aman' }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center">Belum ada perlengkapan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

    {{-- 4. PDF: KEUANGAN --}}
    @elseif($jenis === 'keuangan')
        <div class="font-bold" style="font-size: 10px; margin-bottom: 4px;">A. RINCIAN MUTASI TRANSAKSI KAS</div>
        <table class="data-table">
            <thead>
                <tr>
                    <th style="width: 4%;">No</th>
                    <th style="width: 12%;">Tanggal</th>
                    <th style="width: 14%;">Kode</th>
                    <th>Keterangan Transaksi</th>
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
                        <td class="text-center">{{ $trx->kode_transaksi }}</td>
                        <td>{{ $trx->deskripsi }}</td>
                        <td>{{ $trx->kategori }}</td>
                        <td class="text-center">{{ $trx->rw ? 'RW ' . $trx->rw : 'Pusat' }}</td>
                        <td class="text-right">{{ $trx->jenis === 'pemasukan' ? 'Rp ' . number_format($trx->nominal, 0, ',', '.') : '-' }}</td>
                        <td class="text-right">{{ $trx->jenis === 'pengeluaran' ? 'Rp ' . number_format($trx->nominal, 0, ',', '.') : '-' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center">Tidak ada transaksi kas.</td>
                    </tr>
                @endforelse
            </tbody>
            <tfoot>
                <tr style="background-color: #f2f2f2; font-weight: bold;">
                    <td colspan="6" class="text-center">TOTAL MUTASI</td>
                    <td class="text-right">Rp {{ number_format($totalPemasukan, 0, ',', '.') }}</td>
                    <td class="text-right">Rp {{ number_format($totalPengeluaran, 0, ',', '.') }}</td>
                </tr>
                <tr style="background-color: #e6e6e6; font-weight: bold;">
                    <td colspan="6" class="text-center">SALDO KAS (Pemasukan - Pengeluaran)</td>
                    <td colspan="2" class="text-center font-bold {{ $saldoKas >= 0 ? 'text-green' : 'text-red' }}">
                        Rp {{ number_format($saldoKas, 0, ',', '.') }}
                    </td>
                </tr>
            </tfoot>
        </table>

        <div class="font-bold" style="font-size: 10px; margin-top: 10px; margin-bottom: 4px;">B. REKAPITULASI PEMBAYARAN IURAN WARGA</div>
        <table class="data-table">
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
                        <td class="text-center">{{ $iur->kode_pembayaran }}</td>
                        <td class="font-bold">{{ $iur->kepalaKeluarga->nama_lengkap ?? '-' }}</td>
                        <td class="text-center">RW {{ $iur->kepalaKeluarga->rw ?? '-' }}</td>
                        <td class="text-center">{{ $iur->periode_label }}</td>
                        <td class="text-center">{{ $iur->tanggal_bayar ? $iur->tanggal_bayar->format('d/m/Y') : '-' }}</td>
                        <td class="text-right">Rp {{ number_format($iur->nominal, 0, ',', '.') }}</td>
                        <td class="text-center">{{ ucfirst($iur->status) }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center">Tidak ada data iuran warga.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    @endif

    {{-- TANDA TANGAN PENGESAHAN --}}
    <table class="sign-table">
        <tr>
            <td style="width: 65%;"></td>
            <td style="width: 35%; text-align: center;">
                Jakarta, {{ now()->translatedFormat('d F Y') }}<br>
                Petugas / Pengelola SIPEJA,<br><br><br><br>
                <strong><u>{{ $user->name }}</u></strong><br>
                Jabatan: {{ $user->role_label }}
            </td>
        </tr>
    </table>

</body>
</html>
