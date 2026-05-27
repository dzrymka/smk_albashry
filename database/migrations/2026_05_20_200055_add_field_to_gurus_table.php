<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('gurus', function (Blueprint $table) {

            $table->string('nama')->after('id');

            $table->string('nip')->nullable();

            $table->string('email')->unique();

            $table->string('phone')->nullable();

            $table->string('mapel')->nullable();

            $table->string('photo')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('gurus', function (Blueprint $table) {

            $table->dropColumn([

                'nama',
                'nip',
                'email',
                'phone',
                'mapel',
                'photo',

            ]);
        });
    }
};
