<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('stok_opname', function (Blueprint $table) {
            $table->id();

            // Relasi ke produk (nama produk & stok sistem diambil dari sini)
            $table->foreignId('produk_id')->constrained('produk')->onDelete('cascade');

            // Stok sistem (diambil dari produk.realstok saat membuat opname)
            $table->integer('stok_sistem')->default(0);

            // Perubahan terakhir (tanggal staff update stok fisik)
            $table->timestamp('perubahan_terakhir')->nullable();

            // Stok fisik dari hasil pengecekan
            $table->integer('stok_fisik')->default(0);

            // Selisih = stok_fisik - stok_sistem
            $table->integer('selisih')->default(0);

            // Tanggal dibuat (tanggal sesi opname dibuat)
            $table->date('tanggal_dibuat');

            // Kode opname unik
            $table->string('kode_opname', 50)->unique();

            // Petugas (staff yang input stok fisik)
            $table->foreignId('petugas_id')->constrained('users')->onDelete('cascade');

            // Keterangan tambahan
            $table->text('keterangan')->nullable();

            // Status opname: pending, disetujui, ditolak, selesai
            $table->enum('status', ['pending', 'disetujui', 'ditolak', 'selesai'])->default('pending');

            $table->text('catatan')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stok_opname');
    }
};
