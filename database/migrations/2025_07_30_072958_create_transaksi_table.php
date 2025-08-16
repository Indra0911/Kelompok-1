<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('transaksi', function (Blueprint $table) {
            $table->id();
            $table->foreignId('produk_id')->constrained('produk')->onDelete('cascade');
            $table->unsignedBigInteger('supplier_id')->nullable();
            $table->foreign('supplier_id')->references('id')->on('supplier')->onDelete('set null');
            $table->enum('jenis_transaksi', ['masuk', 'keluar']);
            $table->integer('jumlah');

            // Tambahan kolom harga_satuan dan total
            $table->decimal('harga_satuan', 15, 2)->nullable();
            $table->decimal('total', 15, 2)->nullable();

            $table->string('keterangan')->nullable();
            $table->enum('status', ['Pending', 'Disetujui', 'Ditolak', 'Dikeluarkan', 'Dikirim'])->default('Pending');
            $table->string('tujuan')->nullable();
            $table->dateTime('tanggal_transaksi')->default(now());
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transaksi');
    }

};
