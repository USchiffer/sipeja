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
        // 1. Tambah keterangan di laporan_kabar_duka
        Schema::table('laporan_kabar_duka', function (Blueprint $table) {
            $table->text('keterangan')->nullable()->after('kontak_pelapor');
        });

        // 2. Tambah nama_sopir di penugasan
        Schema::table('penugasan', function (Blueprint $table) {
            $table->string('nama_sopir', 255)->nullable()->after('petugas_id');
        });

        // 3. Tabel Riwayat Perubahan Status Penugasan
        Schema::create('riwayat_penugasan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('penugasan_id')->constrained('penugasan')->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('status_lama', 50)->nullable();
            $table->string('status_baru', 50);
            $table->text('catatan')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('riwayat_penugasan');

        Schema::table('penugasan', function (Blueprint $table) {
            $table->dropColumn('nama_sopir');
        });

        Schema::table('laporan_kabar_duka', function (Blueprint $table) {
            $table->dropColumn('keterangan');
        });
    }
};
