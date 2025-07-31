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
            $table->unsignedBigInteger('user_id')->nullable()->after('nama_saksi');
            $table->string('no_hp')->nullable()->after('user_id');
            $table->enum('status', ['menunggu', 'disetujui', 'ditolak', 'selesai'])->default('menunggu')->after('no_hp');
            $table->date('tanggal_baptisan')->nullable()->after('status');
            $table->text('catatan_admin')->nullable()->after('tanggal_baptisan');
            $table->unsignedBigInteger('approved_by')->nullable()->after('catatan_admin');
            $table->timestamp('approved_at')->nullable()->after('approved_by');

            $table->foreign('user_id')->references('id')->on('users')->nullOnDelete();
            $table->foreign('approved_by')->references('id')->on('users')->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pembaptisan_kudus', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
            $table->dropForeign(['approved_by']);
            $table->dropColumn([
                'user_id',
                'no_hp',
                'status',
                'tanggal_baptisan',
                'catatan_admin',
                'approved_by',
                'approved_at'
            ]);
        });
    }
};
