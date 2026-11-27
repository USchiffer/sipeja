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
        // 1. Tambah status_keaktifan ke tabel kepala_keluarga jika belum ada
        Schema::table('kepala_keluarga', function (Blueprint $table) {
            if (!Schema::hasColumn('kepala_keluarga', 'status_keaktifan')) {
                $table->enum('status_keaktifan', ['aktif', 'tidak_aktif'])->default('aktif')->after('status_iuran');
            }
        });

        // 2. Buat tabel pembayaran_iuran
        Schema::create('pembayaran_iuran', function (Blueprint $table) {
            $table->id();
            $table->string('kode_pembayaran', 30)->unique();
            $table->foreignId('kepala_keluarga_id')->constrained('kepala_keluarga')->cascadeOnDelete();
            $table->tinyInteger('bulan'); // 1 - 12
            $table->smallInteger('tahun'); // e.g. 2026
            $table->decimal('nominal', 12, 2)->default(20000.00);
            $table->date('tanggal_bayar');
            $table->enum('status', ['lunas', 'belum_lunas'])->default('lunas');
            $table->text('catatan')->nullable();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('kas_transaksi_id')->nullable()->constrained('kas_transaksi')->nullOnDelete();
            $table->timestamps();

            // Mencegah pembayaran ganda untuk satu KK pada periode bulan & tahun yang sama
            $table->unique(['kepala_keluarga_id', 'bulan', 'tahun'], 'unique_iuran_kk_periode');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pembayaran_iuran');

        Schema::table('kepala_keluarga', function (Blueprint $table) {
            if (Schema::hasColumn('kepala_keluarga', 'status_keaktifan')) {
                $table->dropColumn('status_keaktifan');
            }
        });
    }
};
