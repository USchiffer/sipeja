<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. Tabel Laporan Kabar Duka
        Schema::create('laporan_kabar_duka', function (Blueprint $table) {
            $table->id();
            $table->string('kode_laporan', 30)->unique();
            $table->string('nama_jenazah', 255);
            $table->enum('jenis_kelamin', ['L', 'P'])->default('L');
            $table->integer('usia')->nullable();
            $table->dateTime('tanggal_wafat');
            $table->text('alamat_duka');
            $table->string('rt', 10)->nullable();
            $table->string('rw', 10);
            $table->string('status', 30)->default('menunggu'); // 'menunggu', 'proses', 'selesai'
            $table->string('tahap_pengurusan', 100)->default('Laporan Diterima'); // e.g. Memandikan, Mengkafani, Mensholatkan, Pemakaman, Selesai
            $table->string('nama_pelapor', 255)->nullable();
            $table->string('kontak_pelapor', 50)->nullable();
            $table->timestamps();
        });

        // 2. Tabel Aset dan Perlengkapan
        Schema::create('aset', function (Blueprint $table) {
            $table->id();
            $table->string('kode_aset', 30)->unique();
            $table->string('nama_barang', 255);
            $table->string('kategori', 100); // 'Perlengkapan Habis Pakai', 'Peralatan Utama', 'Kendaraan Operasional'
            $table->integer('stok')->default(0);
            $table->integer('minimum_stok')->default(5);
            $table->string('satuan', 50)->default('Unit');
            $table->string('kondisi', 100)->default('Baik');
            $table->string('keterangan', 255)->nullable();
            $table->timestamps();
        });

        // 3. Tabel Penugasan Tim
        Schema::create('penugasan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('laporan_kabar_duka_id')->nullable()->constrained('laporan_kabar_duka')->nullOnDelete();
            $table->foreignId('petugas_id')->constrained('users')->cascadeOnDelete();
            $table->string('judul_tugas', 255);
            $table->string('tim_nama', 100);
            $table->string('lokasi', 255);
            $table->string('status', 30)->default('menunggu'); // 'menunggu', 'proses', 'selesai'
            $table->dateTime('tanggal_penugasan');
            $table->text('catatan')->nullable();
            $table->timestamps();
        });

        // 4. Tabel Kepala Keluarga (untuk data iuran warga)
        Schema::create('kepala_keluarga', function (Blueprint $table) {
            $table->id();
            $table->string('no_kk', 30)->nullable();
            $table->string('nama_lengkap', 255);
            $table->string('nik', 30)->nullable();
            $table->string('rt', 10)->nullable();
            $table->string('rw', 10);
            $table->string('alamat', 255)->nullable();
            $table->string('status_iuran', 30)->default('lunas'); // 'lunas', 'belum_lunas'
            $table->decimal('nominal_iuran_bulanan', 12, 2)->default(25000.00);
            $table->string('phone', 30)->nullable();
            $table->timestamps();
        });

        // 5. Tabel Transaksi Kas & Keuangan
        Schema::create('kas_transaksi', function (Blueprint $table) {
            $table->id();
            $table->string('kode_transaksi', 30)->unique();
            $table->date('tanggal');
            $table->enum('jenis', ['pemasukan', 'pengeluaran']);
            $table->string('kategori', 100); // 'Iuran Warga', 'Infaq Sukarela', 'Pembelian Perlengkapan', 'Operasional Ambulans'
            $table->string('deskripsi', 255);
            $table->decimal('nominal', 15, 2);
            $table->string('rw', 10)->nullable(); // RW asal (jika iuran warga / infaq tingkat RW), null jika pusat
            $table->foreignId('kepala_keluarga_id')->nullable()->constrained('kepala_keluarga')->nullOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kas_transaksi');
        Schema::dropIfExists('kepala_keluarga');
        Schema::dropIfExists('penugasan');
        Schema::dropIfExists('aset');
        Schema::dropIfExists('laporan_kabar_duka');
    }
};
