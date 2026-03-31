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
        Schema::table('ulasanbuku', function (Blueprint $table) {
            $table->unsignedBigInteger('PeminjamanID')->nullable()->after('BukuID');
            $table->foreign('PeminjamanID')->references('PeminjamanID')->on('peminjaman')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('ulasanbuku', function (Blueprint $table) {
            $table->dropForeign(['PeminjamanID']);
            $table->dropColumn('PeminjamanID');
        });
    }
};
