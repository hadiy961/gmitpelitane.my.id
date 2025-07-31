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
        Schema::table('peneguhan_sidi', function (Blueprint $table) {
            // Tambah field yang diperlukan
            $table->string('nama')->nullable(); // Untuk konsistensi dengan notification
            $table->string('tempat_lahir')->nullable();
            $table->date('tanggal_lahir')->nullable();
            $table->string('nama_ayah')->nullable();
            $table->string('nama_ibu')->nullable();
            $table->string('no_hp')->nullable();

            // Approval fields
            $table->foreignId('user_id')->nullable()->constrained()->onDelete('set null');
            $table->enum('status_approval', ['menunggu', 'disetujui', 'ditolak', 'selesai'])->default('menunggu');
            $table->date('tanggal_sidi')->nullable();
            $table->text('catatan_admin')->nullable();
            $table->foreignId('approved_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamp('approved_at')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('peneguhan_sidi', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
            $table->dropForeign(['approved_by']);
            $table->dropColumn([
                'nama',
                'tempat_lahir',
                'tanggal_lahir',
                'nama_ayah',
                'nama_ibu',
                'no_hp',
                'user_id',
                'status_approval',
                'tanggal_sidi',
                'catatan_admin',
                'approved_by',
                'approved_at'
            ]);
        });
    }
};
