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
        Schema::create('administrasi_keuangan', function (Blueprint $table) {
            $table->id();
            $table->string('jenis_administrasi');
            $table->date('tanggal');
            $table->decimal('jumlah', 15, 2);
            $table->string('nama_barang')->nullable();
            $table->string('nama_penjawab')->nullable();
            $table->string('rayon')->nullable();
            $table->string('tempat')->nullable();
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('administrasi_keuangan');
    }
};
