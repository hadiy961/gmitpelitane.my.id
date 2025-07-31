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
        Schema::table('pembaptisan_kudus', function (Blueprint $table) {
            $table->enum('jenis_pendaftaran', ['diri_sendiri', 'orang_lain'])->default('diri_sendiri')->after('user_id');
            $table->string('nama_pendaftar')->nullable()->after('jenis_pendaftaran');
            $table->string('hubungan_dengan_calon')->nullable()->after('nama_pendaftar');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pembaptisan_kudus', function (Blueprint $table) {
            $table->dropColumn(['jenis_pendaftaran', 'nama_pendaftar', 'hubungan_dengan_calon']);
        });
    }
};
