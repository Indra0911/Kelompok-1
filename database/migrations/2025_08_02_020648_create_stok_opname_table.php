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
        Schema::create('stok_opname', function (Blueprint $table) {
            $table->id();
            $table->foreignId('produk_id')->constrained('produk')->onDelete('cascade');
            $table->integer('stok_sistem'); // dari data sistem
            $table->integer('stok_fisik'); // input manual
            $table->integer('selisih'); // stok_fisik - stok_sistem
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // petugas opname
            $table->text('catatan')->nullable();
            $table->timestamp('tanggal_opname')->useCurrent();
            $table->timestamps();
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('stok_opname');
    }
};
