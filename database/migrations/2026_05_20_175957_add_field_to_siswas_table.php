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
        Schema::table('siswas', function (Blueprint $table) {

            $table->string('kewarganegaraan')->nullable();

            $table->string('rt_rw')->nullable();
            $table->string('kelurahan')->nullable();
            $table->string('kecamatan')->nullable();
            $table->string('kabupaten')->nullable();

            $table->string('pekerjaan_ayah')->nullable();
            $table->string('hp_ayah')->nullable();

            $table->string('pekerjaan_ibu')->nullable();
            $table->string('hp_ibu')->nullable();

            $table->string('tahun_lulus')->nullable();

            $table->string('jurusan')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('siswas', function (Blueprint $table) {
            //
        });
    }
};
