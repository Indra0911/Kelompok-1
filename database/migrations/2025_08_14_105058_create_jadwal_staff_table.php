<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jadwal_staff', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('staff_id'); // ID staff
            $table->string('kegiatan'); // Nama tugas/kegiatan
            $table->date('tanggal'); // Tanggal pelaksanaan
            $table->time('jam_mulai'); // Jam mulai
            $table->time('jam_selesai'); // Jam selesai
            $table->enum('status', ['In Review', 'Accepted'])->default('In Review'); // Status konfirmasi
            $table->text('keterangan')->nullable(); // Keterangan dari staff
            $table->text('laporan')->nullable(); // Laporan dari staff
            $table->timestamps();

            $table->foreign('staff_id')->references('id')->on('users')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jadwal_staff');
    }
};
