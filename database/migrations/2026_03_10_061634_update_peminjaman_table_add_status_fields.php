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
        Schema::table('peminjaman', function (Blueprint $table) {
            // Ubah StatusPeminjaman untuk menambah status baru
            // Status: menunggu_konfirmasi, dipinjam, menunggu_pengembalian, dikembalikan, ditolak
            $table->string('StatusPeminjaman', 50)->default('menunggu_konfirmasi')->change();
            
            // Tambah kolom untuk tanggal pengajuan pengembalian
            $table->date('TanggalPengajuanPengembalian')->nullable()->after('TanggalPengembalian');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('peminjaman', function (Blueprint $table) {
            $table->dropColumn('TanggalPengajuanPengembalian');
        });
    }
};
