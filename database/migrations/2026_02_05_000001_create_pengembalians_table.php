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
        Schema::create('pengembalians', function (Blueprint $table) {
            $table->id();
            $table->string('nama_pengembalian');
            $table->foreignId('barang_id')->nullable()->constrained();
            $table->foreignId('peminjaman_id')->nullable()->constrained('peminjams');
            $table->date('tanggal_pengembalian')->nullable();
            $table->enum('status', ['dikembalikan', 'hilang'])->default('dikembalikan');
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pengembalians');
    }
};
