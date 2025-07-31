<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePernikahanTable extends Migration
{
    public function up()
    {
        Schema::create('pernikahan', function (Blueprint $table) {
            $table->id();
            $table->string('nama_laki_laki', 255);
            $table->string('tempat_lahir_laki_laki', 255);
            $table->date('tanggal_lahir_laki_laki');
            $table->string('tempat_sidi_laki_laki', 255);
            $table->date('tanggal_sidi_laki_laki');
            $table->string('nama_perempuan', 255);
            $table->string('tempat_lahir_perempuan', 255);
            $table->date('tanggal_lahir_perempuan');
            $table->string('tempat_sidi_perempuan', 255);
            $table->date('tanggal_sidi_perempuan');
            $table->string('nama_saksi', 255);
            $table->string('dokumen_pdf_path', 255)->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('pernikahan');
    }
}
