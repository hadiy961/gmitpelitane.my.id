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
        Schema::create('jadwal_ibadah', function (Blueprint $table) {
            $table->id();
            $table->foreignId('jenis_ibadah_id')->constrained('jenis_ibadah')->onDelete('cascade');
            $table->date('tanggal');
            $table->time('jam');
            $table->string('tempat');
            $table->string('bahasa')->nullable();
            $table->string('pendeta');
            $table->string('tema')->nullable();
            $table->string('liturgis')->nullable();
            $table->text('keterangan')->nullable();
            $table->boolean('is_aktif')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('jadwal_ibadah');
    }
};
