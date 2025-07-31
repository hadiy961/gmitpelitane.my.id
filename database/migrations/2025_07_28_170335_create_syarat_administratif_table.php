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
        Schema::create('syarat_administratif', function (Blueprint $table) {
            $table->id();
            $table->string('tipe'); // baptisan, sidi, pernikahan, dll
            $table->text('isi_syarat');
            $table->integer('urutan')->default(1);
            $table->boolean('is_wajib')->default(true);
            $table->boolean('aktif')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('syarat_administratif');
    }
};
