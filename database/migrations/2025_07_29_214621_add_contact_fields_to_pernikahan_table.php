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
        Schema::table('pernikahan', function (Blueprint $table) {
            $table->string('email_laki_laki')->after('tanggal_sidi_laki_laki');
            $table->string('no_hp_laki_laki', 20)->after('email_laki_laki');
            $table->string('email_perempuan')->after('tanggal_sidi_perempuan');
            $table->string('no_hp_perempuan', 20)->after('email_perempuan');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pernikahan', function (Blueprint $table) {
            $table->dropColumn([
                'email_laki_laki',
                'no_hp_laki_laki',
                'email_perempuan',
                'no_hp_perempuan'
            ]);
        });
    }
};
